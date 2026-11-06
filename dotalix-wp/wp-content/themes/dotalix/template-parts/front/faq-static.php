<?php
/**
 * Front page section: faq.
 *
 * @package Dotalix
 */

?>
    <!-- ============================================================
         FAQ
         ============================================================ -->
    <section class="section" id="faq" aria-labelledby="faq-title">
      <div class="container">
        <div class="section-heading">
          <p class="eyebrow">FAQ</p>
          <h2 id="faq-title">Questions fréquentes</h2>
        </div>

        <div class="faq container--narrow">
          <details class="faq__item reveal">
            <summary>À qui s’adresse Dotalix ?</summary>
            <div class="faq__answer">
              <p>
                Aux établissements de santé qui gèrent des commandes de dotation :
                équipes soignantes, restauration, diététique et administration.
              </p>
            </div>
          </details>
          <details class="faq__item reveal">
            <summary>Quels sont les profils utilisateurs ?</summary>
            <div class="faq__answer">
              <p>
                Quatre profils : Administrateur (configuration et gestion des
                utilisateurs), Infirmière (commandes), Responsable Cuisine
                (traitement) et Diététicienne (suivi des dotations et rapports).
              </p>
            </div>
          </details>
          <details class="faq__item reveal">
            <summary>Comment passer une commande ?</summary>
            <div class="faq__answer">
              <p>
                Depuis l’espace Infirmière : parcourir le catalogue produits,
                composer le panier puis soumettre la commande. Elle est ensuite
                visible par les équipes concernées.
              </p>
            </div>
          </details>
          <details class="faq__item reveal">
            <summary>Comment suivre les commandes ?</summary>
            <div class="faq__answer">
              <p>
                Chaque commande affiche un statut suivi dans l’espace utilisateur.
                Côté cuisine, une file de commandes priorisée organise le
                traitement par étapes.
              </p>
            </div>
          </details>
          <details class="faq__item reveal">
            <summary>Quelles fonctionnalités sont disponibles pour la restauration ?</summary>
            <div class="faq__answer">
              <p>
                Le profil Responsable Cuisine dispose d’une file de commandes
                priorisée, de la gestion des étapes de traitement, d’ajustements
                et de rapports d’activité.
              </p>
            </div>
          </details>
          <details class="faq__item reveal">
            <summary>Existe-t-il des rapports de suivi de l’activité ?</summary>
            <div class="faq__answer">
              <p>
                Oui. L’espace Diététicienne donne accès à des rapports
                hebdomadaires de dotation et de facturation, des analyses par
                service et des exports Excel.
              </p>
            </div>
          </details>
          <details class="faq__item reveal">
            <summary>Comment obtenir une démonstration ?</summary>
            <div class="faq__answer">
              <p>
                Via le bouton « Demander une démonstration » de cette page, ou en
                écrivant à
                <a href="mailto:<?php echo esc_html( dotalix_contact_email() ); ?>"><?php echo esc_html( dotalix_contact_email() ); ?></a>.
              </p>
            </div>
          </details>
          <details class="faq__item reveal">
            <summary>Quelles sont les modalités de déploiement ?</summary>
            <div class="faq__answer">
              <p>
                Dotalix est une application web hébergée dans le cloud :
                aucune installation locale n’est nécessaire. Les comptes et les
                rôles sont configurés par l’administrateur de l’établissement.
                Les modalités détaillées sont présentées lors de la démonstration.
              </p>
            </div>
          </details>
          <details class="faq__item reveal">
            <summary>Où sont hébergées les données ?</summary>
            <div class="faq__answer">
              <p>
                L’application est hébergée sur une infrastructure cloud
                sécurisée. L’emplacement exact des données et les modalités de
                traitement sont précisés lors de la démonstration et seront
                détaillés dans la politique de confidentialité avant la mise en
                service.
              </p>
            </div>
          </details>
          <details class="faq__item reveal">
            <summary>Quel est le modèle de tarification ?</summary>
            <div class="faq__answer">
              <p>
                La tarification dépend de la taille de l’établissement et des
                profils activés. Elle est présentée lors de la démonstration,
                sans engagement.
              </p>
            </div>
          </details>
          <details class="faq__item reveal">
            <summary>Comment contacter l’équipe ?</summary>
            <div class="faq__answer">
              <p>
                Par e-mail à
                <a href="mailto:<?php echo esc_html( dotalix_contact_email() ); ?>"><?php echo esc_html( dotalix_contact_email() ); ?></a>.
              </p>
            </div>
          </details>
        </div>
      </div>
    </section>

