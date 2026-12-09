<?php

$string['pluginname'] = 'Proveïdor OAuth';
$string['settings'] = 'Configuració del proveïdor OAuth';
$string['addclient'] = 'Afegeix un client nou';
$string['addotherclient'] = 'Afegeix altres clients';
$string['addnodesclient'] = 'Afegeix el client Àgora-Nodes';
$string['addwordpressclient'] = 'Afegeix el client XTECBlocs';

$string['client_id'] = 'Identificador de client';
$string['client_secret'] = 'Clau secreta de client';
$string['redirect_uri'] = 'URL de redirecció';
$string['grant_types'] = 'Tipus de concessió';
$string['scope'] = 'Abast';
$string['user_id'] = 'ID d\'usuari';
$string['wp_url'] = 'URL del blog';

$string['auth_question'] = 'Voleu autorizar l\'accés a <strong>{$a}</strong>?';
$string['auth_question_desc'] = 'L\'aplicació està demanant accés a la informació següent del vostre compte:';
$string['auth_question_login'] = 'L\'aplicació vol tenir accés a la informació de la vostra sessió d\'usuari.';

$string['oauth:manageclients'] = 'Gestiona els clients del proveïdor OAuth';

$string['client_not_exists'] = 'El client no existeix';
$string['saveok'] = 'El client s\'ha desat correctament';
$string['confirmdeletestr'] = 'Segur que voleu eliminar el client {$a}?';
$string['delok'] = 'El client s\'ha eliminat correctament';
$string['client_id_existing_error'] = 'L\'identificador de client especificat ja existeix, cal seleccionar-ne un altre';
$string['insert_error'] = 'S\'ha produït un error en crear el client';
$string['update_error'] = 'S\'ha produït un error en actualitzar la informació del client';
$string['delete_error'] = 'S\'ha produït un error en eliminar el client';

$string['scope_user_info'] = 'Informació del perfil d\'usuari';

$string['event_user_not_granted'] = 'Usuari no autoritzat';
$string['event_user_granted'] = 'Usuari autoritzat';
$string['event_user_info_request'] = 'Petició de dades d\'usuari';
$string['event_user_info_request_failed'] = 'S\'ha produït un error en la petició de dades d\'usuari';

$string['client_id_help'] = 'ID de l\'aplicació per fer servir al formulari del client (XTECBlocs o Nodes) per tal de referenciar el proveïdor. Ha de ser únic. Per exemple, un ID de l\'aplicació vàlid pot ser "blog1" o "nodes".';
$string['redirect_uri_help'] = 'URL a on redirigir després d\'autenticar-se. Per exemple, per a XTECBlocs o Nodes, l\'URL de redirecció ha de ser semblant a: <ul><li>XTECBlocs: <i>https://blocs.xtec.cat/nomdelbloc/wp-content/plugins/wordpress-social-login/hybridauth/callbacks/moodle.php</i></li><li>NODES: <i>https://agora.xtec.cat/nomdelcentre/wp-content/plugins/wordpress-social-login/hybridauth/callbacks/moodle.php</i></li></ul>';

$string['authorize'] = 'Autoritza';
