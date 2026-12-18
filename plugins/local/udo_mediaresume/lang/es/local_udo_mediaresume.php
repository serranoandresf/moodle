<?php
defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Reanudación de audio y video UDO';
$string['privacy:metadata:local_udo_mediaresume'] = 'Guarda la última posición multimedia confirmada en el servidor para ayudar a reanudar un recurso en otro dispositivo. No registra una calificación ni demuestra que el estudiante haya escuchado el contenido.';
$string['privacy:metadata:local_udo_mediaresume:userid'] = 'Identificador del usuario al que pertenece el progreso.';
$string['privacy:metadata:local_udo_mediaresume:cmid'] = 'Actividad Moodle que contiene el recurso multimedia.';
$string['privacy:metadata:local_udo_mediaresume:filename'] = 'Nombre del archivo multimedia dentro de la actividad.';
$string['privacy:metadata:local_udo_mediaresume:contenthash'] = 'Huella del archivo para distinguir versiones del recurso.';
$string['privacy:metadata:local_udo_mediaresume:positionms'] = 'Última posición confirmada en milisegundos.';
$string['privacy:metadata:local_udo_mediaresume:durationms'] = 'Duración reportada por el reproductor en milisegundos.';
$string['privacy:metadata:local_udo_mediaresume:version'] = 'Versión de concurrencia usada para evitar sobrescribir un avance más reciente.';
$string['privacy:metadata:local_udo_mediaresume:timemodified'] = 'Fecha y hora de la última confirmación en servidor.';
$string['privacy:exportpath'] = 'Progreso multimedia';
$string['resume_from'] = 'Se encontró un avance guardado en el servidor desde {$a}.';
$string['resume_button'] = 'Reanudar';
$string['ready_to_track'] = 'El avance se guardará cuando comiences a reproducir.';
$string['progress_unavailable'] = 'No fue posible consultar el avance guardado. La reproducción no se considera sincronizada.';
$string['progress_saved'] = 'Avance confirmado en el servidor: {$a}.';
$string['progress_not_confirmed'] = 'No se pudo confirmar el último avance. Última posición guardada: {$a}.';
$string['newer_server_progress'] = 'Existe un avance más reciente confirmado desde otro dispositivo.';
$string['use_server_position'] = 'Usar avance del servidor ({$a})';
$string['locktimeout'] = 'No se pudo bloquear el registro de progreso. Vuelve a intentarlo.';

$string['start_over_button'] = 'Empezar desde el inicio';

$string['resume_near_end'] = 'El avance guardado está prácticamente al final del recurso. Puedes volver a reproducirlo desde el inicio.';
