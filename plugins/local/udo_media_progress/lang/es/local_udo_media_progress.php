<?php
defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Progreso multimedia UDO';
$string['privacy:exportpath'] = 'Progreso de reproducción multimedia';
$string['privacy:metadata:progress'] = 'Esta tabla guarda el punto de reproducción del estudiante para reanudar recursos de audio compatibles desde otros dispositivos.';
$string['privacy:metadata:progress:userid'] = 'Identificador Moodle del estudiante propietario del registro.';
$string['privacy:metadata:progress:courseid'] = 'Curso Moodle que contiene la actividad multimedia.';
$string['privacy:metadata:progress:cmid'] = 'Actividad Moodle que contiene el archivo multimedia.';
$string['privacy:metadata:progress:resourcekey'] = 'Identificador estable de la actividad correspondiente al recurso.';
$string['privacy:metadata:progress:contenthash'] = 'Hash inmutable del archivo Moodle para distinguir medios reemplazados.';
$string['privacy:metadata:progress:positionms'] = 'Última posición de reproducción en milisegundos.';
$string['privacy:metadata:progress:maxpositionms'] = 'Mayor posición de reproducción alcanzada en milisegundos.';
$string['privacy:metadata:progress:durationms'] = 'Duración multimedia en milisegundos, cuando se conoce.';
$string['privacy:metadata:progress:revision'] = 'Revisión de concurrencia para evitar que un dispositivo atrasado sobrescriba un avance nuevo.';
$string['privacy:metadata:progress:timecreated'] = 'Momento en que se guardó el primer checkpoint.';
$string['privacy:metadata:progress:timemodified'] = 'Momento de la última actualización del checkpoint.';
