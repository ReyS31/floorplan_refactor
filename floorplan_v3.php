<?php
/**
 * floorplan_v3()
 * floorplan_v3_user_functions()
 * floorplan_v3_crud_functions()
 *
 * Refactor notes:
 * - Same public function names and parameters.
 * - Large inline JS/CSS blocks extracted into /assets for clarity.
 * - No new DB tables, no inferred SQL.
 */

require_once __DIR__ . '/floorplan_lib.php';

function floorplan_v3($params){
    $default_params                                                             =   [
                                                                                        "edit_mode"=>false,
                                                                                        "event_id"=>null,
                                                                                        "floorplan_id"=>null,
                                                                                    ];
    foreach($params as $k=>$v){
        ${$k} = $v;
    }
    ?>
    <? floorplan_lib('leaflet') ?>
    <? floorplan_lib('geoman') ?>
    <? floorplan_lib('minimap') ?>
    <? floorplan_lib('fillPattern') ?>
    <? floorplan_lib('swf_class_utils') ?>
    <? floorplan_lib('swf_geom') ?>

    <!-- <script src="https://cdn.jsdelivr.net/npm/leaflet-geometryutil@0.10.3/src/leaflet.geometryutil.min.js"></script> -->

    <style>
<?php include __DIR__ . '/assets/css/floorplan_v3.css'; ?>
    </style>

    <div class="row" style="margin: 0px;height:100%;">
        <div class="col s12" id="floorplan1" style="padding: 0px; height:100%; border-radius: 3px; background-color: white;">
            <div id="floorplan_cube" style="width:100%;height:100%;" tabindex="0"></div>
        </div>
    </div>

    <script>
<?php include __DIR__ . '/assets/js/floorplan_v3.core.js'; ?>
    </script>

    <script>
<?php include __DIR__ . '/assets/js/floorplan_v3.helpers.js'; ?>
    </script>

    <?
        if($edit_mode){
            floorplan_v3_crud_functions($params);
        }else{
            floorplan_v3_user_functions($params);
        }
    ?>
    <?
}

function floorplan_v3_user_functions($params){
    foreach($params as $k=>$v){
        ${$k} = $v;
    }
    ?>
    <script>
<?php include __DIR__ . '/assets/js/floorplan_v3.user.js'; ?>
    </script>
    <?
}

function floorplan_v3_crud_functions($params){
    foreach($params as $k=>$v){
        ${$k} = $v;
    }
    ?>
    <? floorplan_lib('element_to_path') ?>

    <script>
<?php include __DIR__ . '/assets/js/floorplan_v3.edit.class.js'; ?>
    </script>

<?php include __DIR__ . '/assets/php/trumbowyg_includes.php'; ?>

    <script>
<?php include __DIR__ . '/assets/js/floorplan_v3.edit.init.js.php'; ?>
    </script>
    <?
}
