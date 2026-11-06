<?php
/**
 * Home schema: demo request form texts.
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

$dotalix_fields = array(
	'eyebrow'         => array( __( 'Sur-titre', 'dotalix' ), 'Contact' ),
	'title'           => array( __( 'Titre', 'dotalix' ), 'Demander une démonstration' ),
	'label_name'      => array( __( 'Champ « nom »', 'dotalix' ), 'Nom et prénom' ),
	'label_email'     => array( __( 'Champ « e-mail »', 'dotalix' ), 'E-mail professionnel' ),
	'label_org'       => array( __( 'Champ « établissement »', 'dotalix' ), 'Établissement' ),
	'label_role'      => array( __( 'Champ « fonction »', 'dotalix' ), 'Fonction' ),
	'label_phone'     => array( __( 'Champ « téléphone »', 'dotalix' ), 'Téléphone' ),
	'label_message'   => array( __( 'Champ « message »', 'dotalix' ), 'Message' ),
	'optional'        => array( __( 'Mention des champs facultatifs', 'dotalix' ), '(facultatif)' ),
	'required_note'   => array( __( 'Mention des champs obligatoires', 'dotalix' ), '* Champs obligatoires' ),
	'submit_label'    => array( __( 'Bouton d’envoi', 'dotalix' ), 'Envoyer la demande' ),
	'sending_label'   => array( __( 'Message pendant l’envoi', 'dotalix' ), 'Envoi en cours…' ),
	'success_message' => array( __( 'Message de confirmation', 'dotalix' ), 'Votre demande a bien été envoyée. L’équipe vous recontactera rapidement pour organiser la démonstration.' ),
	'error_message'   => array( __( 'Message d’échec (suivi de l’e-mail de contact)', 'dotalix' ), 'L’envoi a échoué. Réessayez, ou contactez-nous à' ),
);

$dotalix_schema = array();
foreach ( $dotalix_fields as $dotalix_key => $dotalix_field ) {
	$dotalix_schema[ $dotalix_key ] = array(
		'type'    => 'text',
		'label'   => $dotalix_field[0],
		'default' => $dotalix_field[1],
	);
}
$dotalix_schema = array_slice( $dotalix_schema, 0, 2, true ) + array(
	'lead' => array(
		'type'    => 'textarea',
		'label'   => __( 'Introduction', 'dotalix' ),
		'default' => 'Décrivez votre contexte en quelques lignes : l’équipe vous recontacte pour organiser une présentation adaptée à votre établissement.',
	),
) + array_slice( $dotalix_schema, 2, null, true );

return array(
	'id'          => 'demo',
	'title'       => __( '12. Formulaire de démonstration', 'dotalix' ),
	'description' => __( 'Le destinataire des demandes se règle dans Réglages → Dotalix.', 'dotalix' ),
	'fields'      => $dotalix_schema,
);
