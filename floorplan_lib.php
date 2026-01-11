<?php
/**
 * floorplan_lib()
 *
 * Refactor notes:
 * - Same public API: floorplan_lib($name)
 * - Switch body moved into /floorplan_lib_cases/*.inc.php for readability.
 * - No logic changes inside the extracted case bodies.
 */
function floorplan_lib($name){
    $okgo = false;

    // Hard allow-list to avoid accidental path traversal.
    $cases = [
        'leaflet'         => __DIR__ . '/floorplan_lib_cases/leaflet.inc.php',
        'geoman'          => __DIR__ . '/floorplan_lib_cases/geoman.inc.php',
        'minimap'         => __DIR__ . '/floorplan_lib_cases/minimap.inc.php',
        'fillPattern'     => __DIR__ . '/floorplan_lib_cases/fillPattern.inc.php',
        'SmoothWheelZooom'=> __DIR__ . '/floorplan_lib_cases/SmoothWheelZooom.inc.php',
        'swf_class_utils' => __DIR__ . '/floorplan_lib_cases/swf_class_utils.inc.php',
        'swf_geom'        => __DIR__ . '/floorplan_lib_cases/swf_geom.inc.php',
        'element_to_path' => __DIR__ . '/floorplan_lib_cases/element_to_path.inc.php',
        'helpers'         => __DIR__ . '/floorplan_lib_cases/helpers.inc.php',
        'example'         => __DIR__ . '/floorplan_lib_cases/example.inc.php',
    ];

    if(!isset($cases[$name])){
        return;
    }

    include $cases[$name];

    // Preserve original behaviour: only run the "dedupe" helper when a case set $okgo = true.
    if($okgo){
        ?>
        <script id="floorplan_lib_<?= $name ?>">
            if($("script#script_<?= $name ?>").length==0){
                $("#temp_script_<?= $name ?>").get(0).id = "script_<?= $name ?>"
            }
            if($("style#style_<?= $name ?>").length==0){
                $("#temp_style_<?= $name ?>").get(0).id = "style_<?= $name ?>"
            }
            $("#temp_style_<?= $name ?>,#temp_script_<?= $name ?>,#floorplan_lib_<?= $name ?>").remove()
        </script>
        <?php
    }
}
