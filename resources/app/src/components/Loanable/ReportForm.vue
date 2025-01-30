<template>
  <b-form class="form" @submit.prevent="submit">

    <forms-validated-input
      type="checkboxes"
      :name="`damage${_uid}`"
      label="Y a t il les dommages suivants : "
      :value="selectedDamage"
      @input="checkDamages"
      :options="damageList"
      :switches="false"
      :stacked="false"
    />
    <forms-validated-input
      type="textarea"
      :name="`details${_uid}`"
      label="Détails des dommages : "
      placeholder="Décrivez les dommages présents"
      :value="report.details"
      @input="setDetails"
    />
    <label for="report_picture">
      {{ $i18n.t("location.pictures."+report.location) }}
    </label>
    <multiple-images-uploader
      :field="`report_picture${_uid}`"
      label=""
      preview-aspect-ratio="1"
      :value="report.pictures"
      @input="setPicture"
      @delete="removePicture"
      remove-image-text="Supprimer"
      placeholder="Ajouter une photo"
    />
    
    <div v-if="incident && showIncident">
      <p>Dommages déclaré dans un incident en cours :</p>
      <loan-incident-details
        :action="{
          reports:[incident],
          status: incident.incident.status,
          created_at:incident.created_at
        }"
        :borrower-name="incident.incident.loan.borrower_user_full_name"
      />
      <b-button variant="primary" @click="integrate">
        Intégrer la description des dommages
      </b-button>
    </div>

  </b-form>
</template>
<script>
import FormsValidatedInput from "@/components/Forms/ValidatedInput.vue";
import MultipleImagesUploader from "@/components/Forms/MultipleImagesUploader.vue";
import LoanIncidentDetails from "@/components/Loan/IncidentDetails.vue";

import locales from "@/locales";

export default {
  name: "ReportForm",
  props: {
    report: { type: Object, required: true },
    incident: { type: Object },
  },
  data() {
    return {
      selectedDamage: [], // Must be an array reference!
      damageList: [
        { text: 'rayure', value: 'scratch' },
        { text: 'chocs', value: 'bumps' },
        { text: 'tache', value: 'stain' },
      ],
      nextPicture: null,
      debounceUpdate: null,
      showIncident: true,
    }
  },
  methods: {
    update(report) {
        this.$emit('update', {
          ...this.report,
          ...report,
        })
    },
    checkDamages(list) {
      this.update({
        scratch: list.includes('scratch'),
        bumps: list.includes('bumps'),
        stain: list.includes('stain'),
      })
    },
    setDetails(details) {
      if( this.debounceUpdate ) clearTimeout(this.debounceUpdate);
      this.debounceUpdate = setTimeout(() => {
        this.update({details})
      }, 100)
    },
    setPicture(picture) {
      this.update({pictures: [...this.report.pictures, picture]})
    },
    removePicture(index) {
      this.update({pictures: this.report.pictures.toSpliced(index, 1)})
    },
    integrate(){
      if( this.incident.scratch ) this.selectedDamage.push('scratch')
      if( this.incident.bumps ) this.selectedDamage.push('bumps')
      if( this.incident.stain ) this.selectedDamage.push('stain')

      // copy pictures
      Promise.all(this.incident.pictures.map(picture => fetch(picture.url)
        .then(async response => {
          // get image data as content
          const imgBlob = await response.blob()
          return {imgBlob, type: response.headers.get("Content-Type")}
        })
        .then(async ({ imgBlob, type }) => {
          // Load image data into file input
          const file = new File([imgBlob], picture.filename, {
            type,
            lastModified: new Date().getTime()
          }, 'utf-8');

          const formData = new FormData();
          formData.append(picture.field, file, picture.filename)
          formData.append('field', picture.field);

          // Save the image on the server as a new file
          return this.$store.dispatch("images/upload", formData);
        }).then(this.setPicture)
      )).then(() => this.showIncident = false)

      this.update({
        details: [this.report.details, this.incident.details].join("\n"),
        scratch: this.report.scratch || this.incident.scratch,
        bumps: this.report.bumps || this.incident.bumps,
        stain: this.report.stain || this.incident.stain,
      })
    },
  },
  mounted() {
    if( this.report.scratch ) this.selectedDamage.push('scratch')
    if( this.report.bumps ) this.selectedDamage.push('bumps')
    if( this.report.stain ) this.selectedDamage.push('stain')
  },
  components: {FormsValidatedInput, MultipleImagesUploader, LoanIncidentDetails},
  i18n: {
    messages: {
      fr: {
        ...locales.fr.reports,
      },
    },
  },
}</script>
