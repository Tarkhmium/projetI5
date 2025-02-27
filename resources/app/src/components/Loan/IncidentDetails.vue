<template>
  <div>
    <h3 v-if="action.incident_type === 'accident'">Voiture immobilisée</h3>
    <h3 v-else-if="action.incident_type === 'small_incident'">Dégâts mineurs</h3>
    <p class="loan-actions-incident__borrower">
      {{ borrower.user.name }} le {{ action.created_at | datetime }}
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
  </div>
</template>

<script>
import locales from "@/locales";

export default {
  name: "LoanIncidentDetails",
  props: {
    action: {
      type: Object,
      required: true,
    },
    borrower: {
      type: Object,
      required: true,
    },
  },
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
</style>
