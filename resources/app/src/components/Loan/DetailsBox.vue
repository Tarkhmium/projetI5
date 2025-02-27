<template>
  <div class="loanable-details-box">
    <b-card :img-src="loanable.image ? loanable.image.url : ''" img-top>
      <b-card-title class="mb-2">
        <a v-if="loanableUrl" :href="loanableUrl">{{ loanable.name }}</a>
        <span v-else>{{ loanable.name }}</span>
      </b-card-title>
      <div class="details-toggle mb-3" v-b-toggle.loanable-details>
        {{ $t("details_box.details") | capitalize }} {{ prettyType }}
        <icons-caret class="b-icon" />
      </div>
      <b-card-text>
        <b-collapse id="loanable-details" role="tabpanel" accordion="loanable-details">
          <div>
            <div v-if="loanable.type === 'bike'">
              <dl>
                <dt>{{ $t("loanable.fields.model") | capitalize }}</dt>
                <dd>{{ loan.bike.model }}</dd>
                <dt>{{ $t("loanable.fields.bike_type") | capitalize }}</dt>
                <dd>{{ $t(`loanable.bike_types.${loan.bike.bike_type}`) | capitalize }}</dd>
                <dt>{{ $t("loanable.fields.size") | capitalize }}</dt>
                <dd>
                  {{ $t(`loanable.sizes.${loan.bike.size}`) | capitalize }}
                </dd>
              </dl>
            </div>
            <div v-else-if="loanable.type === 'trailer'">
              <dl>
                <dt>{{ $t("loanable.fields.maximum_charge") | capitalize }}</dt>
                <dd>{{ loan.trailer.maximum_charge }}</dd>
                <dt>{{ $t("loanable.fields.dimensions") | capitalize }}</dt>
                <dd>{{ loan.trailer.dimensions }}</dd>
              </dl>
            </div>
            <div v-else-if="loanable.type === 'car'">
              <dl>
                <dt>{{ $t("loanable.fields.brand") | capitalize }}</dt>
                <dd>{{ loan.car.brand }}</dd>
                <dt>{{ $t("loanable.fields.model") | capitalize }}</dt>
                <dd>{{ loan.car.model }}</dd>
                <dt>{{ $t("loanable.fields.year_of_circulation") | capitalize }}</dt>
                <dd>{{ loan.car.year_of_circulation }}</dd>
                <dt>{{ $t("loanable.fields.transmission_mode") | capitalize }}</dt>
                <dd>
                  {{ $t(`loanable.transmission_modes.${loan.car.transmission_mode}`) | capitalize }}
                </dd>
                <dt>{{ $t("loanable.fields.engine") | capitalize }}</dt>
                <dd>{{ $t(`loanable.engines.${loan.car.engine}`) | capitalize }}</dd>
                <dt>{{ $t("loanable.fields.papers_location") | capitalize }}</dt>
                <dd>
                  {{ $t(`loanable.papers_locations.${loan.car.papers_location}`) | capitalize }}
                </dd>
              </dl>
            </div>
          </div>
        </b-collapse>
        <template v-if="!isOwner || ownerUrl">
          <hr />
          <dl>
            <dt>{{ $t("loanable.fields.owner_id") | capitalize }}</dt>
            <dd class="owner-details">
              <a :href="ownerUrl" v-if="ownerUrl">
                {{ ownerName }}
              </a>
              <span v-else>{{ ownerName }}</span>
              <template v-if="loanable.owner && loanable.owner.user.email">
                <br />
                {{ loanable.owner.user.email }}
              </template>
              <template v-if="loanable.owner && loanable.owner.user.phone">
                <br />
                {{ loanable.owner.user.phone }}
              </template>
            </dd>
          </dl>
        </template>

        <template v-if="!isBorrower || borrowerUrl">
          <dl>
            <dt>{{ $t("fields.borrower_id") | capitalize }}</dt>
            <dd>
              <a :href="borrowerUrl" v-if="borrowerUrl">
                {{ loan.borrower.user.full_name }}
              </a>
              <span v-else>{{ loan.borrower.user.full_name }}</span>
              <br v-if="loan.borrower.user.email" />
              {{ loan.borrower.user.email }}
              <br v-if="loan.borrower.user.phone" />
              {{ loan.borrower.user.phone }}
            </dd>
          </dl>
        </template>

        <hr />
        <div class="reports-pictures">
          <h5>État du véhicule</h5>
          <b-row>
            <b-col md="3" v-for="picture in reportsPictures" :key="picture.id">
              <figure>
                <img :src="picture.sizes.thumbnail">
              </figure>
            </b-col>
          </b-row>
          <router-link :to="`/profile/loanables/${loanable.id}#reports`" class="d-block mb-2">
            <icons-caret class="b-icon" />
            Fiche de l’état complet du véhicule
          </router-link>
        </div>
        <hr />

        <dl class="mb-0">
          <template v-if="loanable.comments">
            <dt>{{ $t("loanable.fields.comments") | capitalize }}</dt>
            <dd class="user_text">{{ loanable.comments }}</dd>
          </template>

          <template v-if="showInstructions && loanable.instructions">
            <dt>{{ $t("loanable.fields.instructions") | capitalize }}</dt>

            <dd class="user_text">{{ loanable.instructions }}</dd>
          </template>

          <template v-if="loanable.location_description">
            <dt >{{ $t("loanable.fields.position") | capitalize }}</dt>
            <dd>
              <div class="mb-2">{{ loanable.location_description }}</div>
            </dd>
          </template>
        </dl>
        <!-- désactivation des incidents le temps de trouver le bon process
        <div v-if="loan.id && !isOwner">
          <p>Si vous constatez que le véhicule présente un dommage non déclaré sur
          cette fiche, vous pouvez déclarer un incident.</p>
          <b-button variant="primary" class="w-100"
            @click="addIncident('accident')"
            :disabled="!hasReachedStep('takeover')"
          >
            Déclarer un incident
          </b-button>
        </div>-->
      </b-card-text>
    </b-card>
  </div>
</template>

<script>
import locales from "@/locales";
import UserMixin from "@/mixins/UserMixin";
import IconsCaret from "@/assets/icons/caret.svg";

export default {
  name: "LoanDetailsBox",
  mixins: [UserMixin],
  components: {IconsCaret},
  props: {
    loan: {
      type: Object,
      required: false,
    },
    loanable: {
      type: Object,
      required: true,
    },
    loanLoading: {
      type: Boolean,
      required: true,
      default: false,
    },
    showInstructions: {
      type: Boolean,
      required: false,
      default: false,
    },
    vertical: {
      type: Boolean,
      required: false,
      default: false,
    },
  },
  computed: {
    loanableUrl() {
      if (this.isLoanAdmin) {
        return "/admin/loanables/" + this.loan.loanable.id;
      }

      return "";
    },
    ownerUrl() {
      const ownerId = this.loan.loanable?.owner?.user.id;

      if (ownerId && this.isLoanAdmin) return "/admin/users/" + ownerId;

      return "";
    },
    borrowerUrl() {
      const borrowerId = this.loan.borrower?.user.id;

      if (borrowerId && this.isLoanAdmin) return "/admin/users/" + borrowerId;

      return "";
    },
    isLoanAdmin() {
      return this.loan.loanable && this.isAdminOfLoanable(this.loan.loanable);
    },
    isBorrower() {
      return this.user.id === this.loan.borrower.user.id;
    },
    isOwner() {
      return this.user.id === this.loan.loanable?.owner?.user.id;
    },
    prettyType() {
      switch (this.loan.loanable.type) {
        case "car":
          return "de la voiture";
        case "bike":
          return "du vélo";
        case "trailer":
          return "de la remorque";
        default:
          return "de l'objet";
      }
    },
    ownerName() {
      if( this.loanable.owner ) {
        return this.loanable.owner.user.full_name;
      } else if( this.loanable.community ) {
        return `${this.loan.loanable.community.name} (${this.loanable.name})`;
      } else return this.loanable.name;
    },
    reportsPictures() {
      return this.loanable.reports?.flatMap(r => r.pictures)
    },
  },
  methods: {
    hasReachedStep(step) {
      const { id, actions } = this.loan;
      const intention = actions.find((a) => a.type === "intention");
      const prePayment = actions.find((a) => a.type === "pre_payment");
      const takeover = actions.find((a) => a.type === "takeover");
      const handover = actions.find((a) => a.type === "handover");
      const payment = actions.find((a) => a.type === "payment");

      switch (step) {
        case "creation":
          return !!id;
        case "intention":
          return intention && !!intention.executed_at;
        case "pre_payment":
          return prePayment && !!prePayment.executed_at;
        case "takeover":
          return takeover && !!takeover.executed_at;
        case "handover":
          return handover && !!handover.executed_at;
        case "payment":
          return payment && !!payment.executed_at;
        default:
          return false;
      }
    },
    addIncident(type) {
      const handover = this.loan.actions.find((a) => a.type === "handover");

      if (handover) {
        const indexOfHandover = this.loan.actions.indexOf(handover);
        this.loan.actions.splice(indexOfHandover, 0, {
          status: "in_process",
          incident_type: type,
          type: "incident",
          loan_id: this.loan.id,
          reports: [],
        });
      }

      setTimeout(() => {
        const el = document.getElementById("loan-incident-new");
        this.$scrollTo(el);
      }, 10);
    },
  },
  i18n: {
    messages: {
      en: {
        loanable: locales.en.loanables,
        ...locales.en.loans,
      },
      fr: {
        loanable: locales.fr.loanables,
        ...locales.fr.loans,
      },
    },
  },
};
</script>

<style lang="scss">
.loanable-details-box {
  .details-toggle {
    color: $primary;
    position: relative;
    &:hover {
      text-decoration: underline;
    }
    .b-icon {
      transition: 0.3s;
      fill: $primary;
      position: absolute;
      right: 0;
      transform: rotate(90deg);
    }
    &.not-collapsed .b-icon {
      transform: rotate(270deg);
    }
  }
  .card-img-top {
    aspect-ratio: 16 / 10;
    object-fit: cover;
  }
  .user_text {
    // Show line feeds in comments, instructions and location_description
    white-space: pre-line;
  }
  dt {
    font-weight: 400;
    font-size: 0.8rem;
    color: $content-neutral-secondary;
    margin-bottom: 0.5rem;
  }
  dd {
    margin-bottom: 1rem;
  }
  dl {
    margin-bottom: 0;
  }
  hr {
    margin-top: 0;

    margin-bottom: 1rem;
  }
  .reports-pictures {
    .b-icon {
      fill: $primary;
    }
    .row {
      padding-right: 10px;
      padding-left: 10px;
      .col-md-3 {
        padding-right: 5px;
        padding-left: 5px;
      }
      figure {
        aspect-ratio: 1/1;
        margin-bottom: 10px;
        img {
          object-fit: cover;
          height: 100%;
          width: 100%;
        }
      }
    }
  }
}
</style>
