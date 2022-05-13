<template>
  <div class="loanable-details-vert">
    <header class="loanable-details-vert__header">
      <!-- Le bouton close en overlay? Est-ce que c'est cohérent avec ce qu'on a déjà? -->
      <!-- Hauteur prescrite du header, de la photo, etc. pour laisser place aux icônes -->
      <img class="loanable-details-vert__loanable-image" src="/assets/images/thumbnail_Velo.jpg">

<!-- Cercle autour. Inclus ou pas dans le 3rem? -->
<!-- rounded-circle, est-cequ'on veut cette classe? -->
      <img style="" class="rounded-circle loanable-details-vert__owner-avatar" src="/assets/images/Avatar1.png">

      <div class="loanable-details-vert__icon-bar">
        <a href="#vehicle"><icons-help-circle class="icon loanable-details-vert__icon"/></a>
        <a href="#loan"><icons-map class="icon loanable-details-vert__icon"/></a>
        <a href="#location"><icons-map class="icon loanable-details-vert__icon"/></a>
        <a href="#calendar"><icons-calendar class="icon loanable-details-vert__icon"/></a>
      </div>
    </header>
<!--
  P-ê pas un hr, mais une bordure, pour pas avoir la marge en dessous. Donner une indication que du contenu se trouve masqué
  Voir les meilleures pratiques.
  Décider où ça doit aussi être fait.
-->
    <main>
<!-- Plus simple de scroller, avec un anchor. -->
<!-- Penser qu'on pourrait ajouter des slots pour ajouter des sections à un layout.
     Ce serait de faire sortir le layout d<ici, ici, on est dasne la compsante.
-->

      <section id="vehicle" class="vehicule">
        <h2>Vélo</h2>
        <ul>
        <li>Vélo-cargo électrique- Fleury Est</li>
        <li>Modèle: Tern GSD S10 LX</li>
        <li>Type: Électrique</li>
        <li>Taille: Moyen</li>
        <!-- Si on hover ou tap sur l<avatar?-->
        <li>Propriétaire: Flotte LocoMotion Ahuntsic</li>
        <li>En libre service</li>
        <li>Commentaites: Attention pour enlever la béquille, il faut pousser le bouton sur le guidon!</li>
        <li>Instructions: Attention pour enlever la béquille, il faut pousser le bouton sur le guidon!</li>
        </ul>
      </section>
      <hr/>
      <section id="loan" class="loan-estimate">
        <h2>Emprunt</h2>
        Combien ça coûte?
        Comment est établie la tarification.
        Mettre une icône cash...
        Barrée, si emprunt gratuit, avec un hover-tap text.
      </section>
      <hr/>
      <section id="location" class="location">
        <h2>Localisation</h2>
        Carte
        <span>Précisions: au 10504 rue De la Roche</span>
      </section>
      <hr/>
      <section id="calendar" class="calendar">
        <h2>Disponibilité</h2>
        Calendrier
      </section>
      <section id="access" class="access">
        <h2>Accès</h2>
        Accès
      </section>
    </main>
    <footer>
      <button type="button" class="btn btn-outline-primary"> Demande d'emprunt </button>
    </footer>
  </div>
</template>

<script>
import IconsCalendar from "@/assets/icons/calendar.svg";
import IconsHelpCircle from "@/assets/icons/help-circle.svg";
// Use that until we have a map icon.
import IconsMap from "@/assets/icons/image.svg";

export default {
  name: "LoanableDetailsVert",
  components: {
    "icons-calendar": IconsCalendar,
    "icons-help-circle": IconsHelpCircle,
    "icons-map": IconsMap,
    // icone cash + strike-through.
  },
}
</script>

<style lang="scss">
.community-map .gm-style-iw-d {
  max-height: none !important;
  overflow-y: hidden;
}
.community-map .gm-style .gm-style-iw-c {
  padding: 0 !important;
}

.loanable-details-vert {
//height: 24rem;

  // Redéfinir tous les en-têtes
  h2 {
    font-size: 1.4rem;
    margin: 0;
  }


  // rename class
  ul {
    list-style: none;
    margin-left: 0;
    padding-left: 0;
  }

  hr {
    margin: 0.5rem 0;
  }

  header {
// Cette couleur n'est pas dans notre palette, c'est juste pour voir.
    border-bottom: 1px solid #dddddd;
  }
  footer {
// Cette couleur n'est pas dans notre palette, c'est juste pour voir.
    border-top: 1px solid #dddddd;
  }
  main {
    // Scroll shadows:
    // https://css-tricks.com/books/greatest-css-tricks/scroll-shadows/

    // Ce sera pas flex, parce qu'on veut masquer chaque section.
    // La taille de chaque section sera prescrite par la taille de la carte du calendrier et de l'en-tête, qui sera fixe.
    // Si on met cette taille fixe et égale, on pourra facilement créer la fiche horizontale et verticale du même coup.
    // Vertical: on masque les sections, horizontal, on accepte scroll? On crée une prop pour activer l'une ou l'autre.
    display: flex;
    flex-direction: column;

    height:13rem;
    overflow-y: scroll;

    padding-left: 0.5rem;
    padding-bottom: 0.5rem;
  }

  section {
//    min-height:13rem;
  }

  &__header {
    position: relative;
    height: 13rem;
    width:100%;
  }
  &__loanable-image {
    position: relative;
    height: 10rem;
    width:100%;
  }
  &__owner-avatar {
    position: absolute;
    width: 4rem;
    height: 4rem;
    bottom: 0;
    right: 0;
  }
  &__icon-bar {
    height:3rem;
    margin-left: .5rem;
    margin-right: 4.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  &__icon {
    width: 2rem;
    height: 2rem;
  }

/*
  Don't commit this style.
*/
  footer {
    height: 3.25rem;
    padding: 0.5rem;
  }
  footer button {
    display: block;
    margin: 0 auto;
  }
}
</style>
