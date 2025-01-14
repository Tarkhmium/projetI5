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

  </b-form>
</template>
<script>
import FormsValidatedInput from "@/components/Forms/ValidatedInput.vue";
import MultipleImagesUploader from "@/components/Forms/MultipleImagesUploader.vue";

import locales from "@/locales";

export default {
  name: "ReportForm",
  props: {
    report: { type: Object, required: true },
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
    }
  },
  methods: {
    update(report) {
      let reports = [...this.$store.state.loanables.item.reports]
      if( this.report.id ){
        // update existing report
        reports = reports.map(r => r.id == this.report.id ? ({...r, ...report}) : r)
      } else {
        // create a new report
        reports.push({
          ...this.report,
          ...report,
          id: 'new'+this._uid
        })
      }
      console.log('patch', reports)
      this.$store.commit("loanables/patchItem", {reports});
    },
    checkDamages(list) {
      this.update({
        scratch: list.includes('scratch'),
        bumps: list.includes('bumps'),
        stain: list.includes('stain'),
      })
    },
    setDetails(details) {
      this.update({details})
    },
    setPicture(picture) {
      this.update({pictures: [...this.report.pictures, picture]})
    },
    removePicture(index) {
      this.update({pictures: this.report.pictures.toSpliced(index, 1)})
    }
  },
  mounted() {
    if( this.report.scratch ) this.selectedDamage.push('scratch')
    if( this.report.bumps ) this.selectedDamage.push('bumps')
    if( this.report.stain ) this.selectedDamage.push('stain')
  },
  components: {FormsValidatedInput, MultipleImagesUploader},
  i18n: {
    messages: {
      fr: {
        ...locales.fr.reports,
      },
    },
  },
}</script>
