<template>
  <b-card
    no-body
    class="loan-form loan-actions loan-actions-incident"
    :id="`loan-incident-${action.id || 'new'}`"
  >
    <b-card-header
      header-tag="header"
      role="tab"
      class="loan-actions__header"
      v-b-toggle="`loan-actions-incident-${action.id || 'new'}`"
    >
      <b-icon icon="chevron-down" class="toggle-icon"></b-icon>
      <h2>
        <svg-waiting v-if="action.status === 'in_process' && !loanIsCanceled" />
        <svg-check v-else-if="action.status === 'completed'" />
        <svg-danger v-else-if="action.status === 'canceled' || loanIsCanceled" />
        Incident
      </h2>

      <!-- Canceled loans: current step remains in-process. -->
      <span v-if="action.status === 'in_process' && loanIsCanceled">
        Emprunt annulé &bull; {{ item.canceled_at | datetime }}
      </span>
      <span v-else-if="action.status == 'in_process' && !loanIsCanceled"> En cours </span>
      <span v-else-if="action.status === 'completed'">
        Résolu &bull; {{ action.executed_at | datetime }}
      </span>
      <span v-else-if="action.status === 'canceled'">
        Contesté &bull; {{ action.executed_at | datetime }}
      </span>
    </b-card-header>

    <b-card-body>
      <b-collapse
        :id="`loan-actions-incident-${action.id || 'new'}`"
        role="tabpanel"
        accordion="loan-actions"
        :visible="open"
      >
        <div v-if="!action.id && !loanIsCanceled">
          <ol v-if="item.loanable.type === 'car'">
            <li><strong>Asseyez-vous et respirez</strong>: voici les étapes à suivre.</li>
            <li>
              <strong>Sélectionnez le type d'incident</strong>:<br />

              Si la voiture est immobilisée et n’est plus en état de rouler, sélectionnez
              <em>Voiture immobilisée</em><br />

              Si les dégâts sont mineurs et que la voiture peut encore rouler, sélectionnez
              <em>Dégâts mineurs</em>
            </li>
            <li><strong>Suivez les instructions à l'étape suivante</strong></li>
            <li><strong>Remise à disposition</strong></li>
          </ol>

          <validation-observer ref="observer" v-slot="{ passes }">
            <b-form
              :novalidate="true"
              class="form loan-actions-incident__form"
              @submit.stop.prevent="passes(createIncident)"
              @reset.stop.prevent="$emit('reset')"
            >
              <forms-validated-input
                v-if="incidentTypes.length > 1"
                name="incident_type"
                :rules="{ required: true }"
                label="Type d'incident"
                type="select"
                :options="incidentTypes"
                v-model="action.incident_type"
              />

              <forms-validated-input
                name="comments_on_incident"
                :rules="{ required: true }"
                label="Commentaire"
                type="textarea"
                :rows="3"
                v-model="action.comments_on_incident"
              />

              <label>Détail des dommages</label>
              <form-section
                v-for="location in reportLocations"
                :key="location.slug"
                toggleable
                class="mt-2"
                :section-title="location.label"
                :header-level="3"
                :inititally-visible="false"
              >
                <report-form
                  :report="reportOfLocation(location.slug)"
                  @update="updateReport"
                />
              </form-section>

              <div class="loan-actions-incident__buttons text-center">
                <b-button size="sm" type="submit" variant="success" class="mr-3"> Créer </b-button>

                <b-button size="sm" variant="outline-warning" @click="abortAction">
                  Annuler
                </b-button>
              </div>
            </b-form>
          </validation-observer>
        </div>
        <div v-else-if="!action.executed_at && !loanIsCanceled">
          <!-- Action has an id, hence not new, and it is not completed. -->
          <loan-incident-details :action="action" :borrower="borrower" />

          <div class="loan-actions-incident__buttons text-center" v-if="userRoles.includes('owner') || user.role === 'admin'">
            <b-button
              size="sm"
              variant="success"
              class="mr-3"
              :disabled="actionLoading"
              @click="completeAction"
            >
              Résoudre
            </b-button>
          </div>
        </div>
        <div v-else-if="action.status === 'in_process' && loanIsCanceled">
          <p>L'emprunt a été annulé. Cette étape ne peut pas être complétée.</p>
        </div>
        <!-- Action has an id, hence not new, and it is completed. -->
        <loan-incident-details v-else :action="action" :borrower="borrower" />
      </b-collapse>
    </b-card-body>
  </b-card>
</template>

<script>
import FormsValidatedInput from "@/components/Forms/ValidatedInput.vue";
import UserAvatar from "@/components/User/Avatar.vue";
import FormSection from "@/components/Loanable/FormSection.vue";
import ReportForm from "@/components/Loanable/ReportForm.vue";
import LoanIncidentDetails from "@/components/Loan/IncidentDetails.vue";

import LoanActionsMixin from "@/mixins/LoanActionsMixin";
import locales from "@/locales";

export default {
  name: "LoanActionsIncident",
  mixins: [LoanActionsMixin],
  components: {
    FormsValidatedInput,
    UserAvatar,
    FormSection,
    ReportForm,
    LoanIncidentDetails,
  },
  methods: {
    createIncident() {
      if (this.item.loanable.type !== "car") {
        this.action.incident_type = "general";
      }
      if (this.action.reports && this.action.reports.length) {
        this.action.reports = this.action.reports.map(r =>
          r.id.substring && r.id.substring(0,3) == 'new' ?
          ({
            ...r,
            id: undefined
          }) :
        r)
      }
      this.createAction();
    },
    reportOfLocation(location) {
      let reportsOfLocation = this.action.reports.find(r => r.location == location)
      if( reportsOfLocation ) return reportsOfLocation
      else return {
        location,
        scratch: false,
        bumps: false,
        stain: false,
        details: null,
        loanable_id: this.item.loanable.id,
        incident_id: this.action.id,
        pictures: [],
      }
    },
    updateReport(report) {
      let reports = [...this.action.reports]
      if( report.id ){
        // update existing report
        reports = reports.map(r => r.id == report.id ? ({...r, ...report}) : r)
      } else {
        // create a new report
        reports.push({
          ...report,
          id: 'new' + report.location + this._uid
        })
      }
      this.action.reports = reports
    },
  },
  computed: {
    incidentTypes() {
      switch (this.item.loanable.type) {
        case "car":
          return [
            { value: "accident", text: "Voiture immobilisée" },
            { value: "small_incident", text: "Dégâts mineurs" },
          ];
        default:
          return [{ value: "general", text: "Incident avec une remorque ou un vélo" }];
      }
    },
    reportLocations() {
      return Object.entries(locales.fr.reports.location.label).map(l => ({
        slug: l[0],
        label: l[1]
      }))
    },
  },
};
</script>
