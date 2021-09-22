<template>
  <b-alert variant="info" show class="mailchimp-newsletter">
    <form
      :action="mailchimpAction"
      method="post"
      name="mc-embedded-subscribe-form"
      novalidate=""
      target="_blank"
    >
      <div>
        <label for="mce-EMAIL"><strong>Communication</strong></label>
        <div>
          <div>
            <fieldset name="interestgroup_field">
              <label for="gdpr_28697">
                <input
                  name="gdpr[28697]"
                  type="checkbox"
                  value="Y"
                  v-model="item.opt_in_newsletter"
                  @click="emitOptIn"
                />
                 J'aimerais recevoir des nouvelles de Solon (activités, fonctionnalités, etc.).
              </label>
            </fieldset>

            <p>
              <small>Toutes les communications de Solon sont propres aux différentes actions citoyennes de votre quartier. Vous pouvez vous désinscrire &agrave; tout moment.
              </small>
            </p>
          </div>

        </div>

        <div>
        </div>
      </div>
    </form>
  </b-alert>
</template>

<script>
export default {
  name: "MailchimpNewsletter",
  props: {
    item: {
      type: Object,
      required: true,
    },
  },
  data() {
    return {
      mailchimpAction:
        "https://solon-collectif.us18.list-manage.com/subscribe/post" +
        "?u=23711ba00aedd74268f1974a9&amp;id=0e5ad9b3b1",
    };
  },
  methods: {
    emitOptIn(val) {
      this.$emit("optin", val.target.checked);
    },
  },
};
</script>

<style lang="scss"></style>
