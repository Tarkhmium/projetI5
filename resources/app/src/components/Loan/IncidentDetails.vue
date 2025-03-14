<template>
  <div :class="{'loan-actions-incident': true, loading: action.loading}">
    <span v-if="action.status === 'in_process'" class="loan-actions-incident__status warning">
      En attente
    </span>
    <span v-else-if="action.status === 'completed'" class="loan-actions-incident__status success">
      Résolu
    </span>
    <h3 v-if="action.incident_type === 'accident'">Voiture immobilisée</h3>
    <h3 v-else-if="action.incident_type === 'small_incident'">Dégâts mineurs</h3>

    <p class="loan-actions-incident__borrower">
      {{ borrowerName }} le {{ action.created_at | datetime }}
    </p>

    <p v-if="action.comments_on_incident" class="loan-actions-incident__description">
      {{ action.comments_on_incident }}
    </p>
    <dl v-if="action.reports && action.reports.length">
      <template v-for="location in reportLocations">
        <dt :key="`${location.slug}-term`" v-if="reportOfLocation(location.slug)">
          {{ location.label }} :
        </dt>
        <dd :key="`${location.slug}-term-${_uid}`" v-if="reportOfLocation(location.slug)">
          {{ damageList(reportOfLocation(location.slug)).join(', ') }}
          <br v-if="damageList(reportOfLocation(location.slug)).length">
          {{ reportOfLocation(location.slug).details }}
        </dd>
      </template>
    </dl>

    <b-row v-if="reportPictures" class="loan-actions-incident__pictures">
      <b-col md="2" v-for="picture in reportPictures" :key="picture.id">
        <figure>
          <a v-if="picture.sizes" :href="picture.url" target="_blank">
            <img :src="picture.sizes.thumbnail" />
          </a>
        </figure>
      </b-col>
    </b-row>

    <b-button
      v-if="canResolve"
      @click="showConfirm = true"
      variant="primary"
      class="loan-actions-incident__resolve"
    >
      Résoudre
    </b-button>
    <b-modal
      v-model="showConfirm"
      :title="`Incident du ${datetime(action.created_at)} - ${borrowerName}`"
      centered no-close-on-backdrop
      footer-class="justify-content-center mb-2"
      cancel-title="Annuler"
      cancel-variant="outline-primary"
      ok-title="Confirmer la résolution"
      @ok="resolve"
      @cancel="showConfirm = false">
      <round-warning width="50px" class="mx-auto d-block my-4" />
      <p style="font-size:20px; text-align:center">
        Résoudre l'incident signifie que vous avez vérifié l'état du véhicule et
        que l'avez pris en compte dans la fiche.
      </p>
      <p style="font-size:20px; text-align:center">
        Après la résolution, la description de l'incident ainsi que les photos
        seront toujours visibles dans la section "Incidents résolus".
      </p>
    </b-modal>
    <layout-loading v-if="action.loading" class="loading-indicator"></layout-loading>
  </div>
</template>

<script>
import locales from "@/locales";
import UserMixin from "@/mixins/UserMixin";
import RoundWarning from "@/assets/icons/round-warning.svg";
import { datetime } from "@/helpers/filters";

export default {
  name: "LoanIncidentDetails",
  props: {
    action: {
      type: Object,
      required: true,
    },
    borrowerName: {
      type: String,
      required: true,
    },
  },
  data: () => ({
    showConfirm: false,
    
  }),
  mixins: [UserMixin],
  components: {RoundWarning},
  computed: {
    reportPictures() {
      return this.action.reports ? this.action.reports.flatMap(r => r.pictures) : []
    },
    reportLocations() {
      return Object.entries(locales.fr.reports.location.label).map(l => ({
        slug: l[0],
        label: l[1]
      }))
    },
    canResolve() {
      let isOwner = false;
      // verify that user is the owner
      if(this.$store.state.loans.item) {
        isOwner = this.isOwnerOfLoanable(this.$store.state.loans.item.loanable);
      } else if(this.$store.state.loanables.item) {
        isOwner = this.isOwnerOfLoanable(this.$store.state.loanables.item);
      }

      return isOwner
        && this.action.incident_type
        && this.action.status != 'completed'
    }
  },
  methods: {
    reportOfLocation(location) {
      return this.action.reports.find(r => r.location == location)
    },
    damageList(report) {
      return [
        { text: 'rayure', value: report.scratch },
        { text: 'chocs', value: report.bumps },
        { text: 'tache', value: report.stain },
      ].filter(d => d.value).map(d => d.text)
    },
    async resolve(){
      this.$emit('resolve')
    },
    datetime,
  }
}
</script>

<style lang="scss" scoped>
.loan-actions-incident__pictures {
  h3 {
    font-weight: bold;
  }
  figure {
    aspect-ratio: 1/1;
    img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
  }
}
.loading-indicator {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
}
.loan-actions-incident.loading {
  opacity: 0.5;
  pointer-events: none;
}
</style>
