<?php
// floorplan_lib case: helpers

            floorplan_lib('swf_geom');
            ?>
            <script id="temp_script_<?= $name ?>">
                function create_feature_svg(json){
                    let abc                                                         =   new swf_geom({source: json.geometry.coordinates[0]})
                    let stroke_html                                                 =   ""
                    let stroke_color_html                                           =   ""
                    let ft                                                          =   {...json.properties.feature_options}
                    
                    if (json.properties.feature_options_override) {
                        ft                                                          =   {...json.properties.feature_options_override}
                    }
                    if (ft.weight > 0) {
                        stroke_html                                                 =   `stroke-width="${ft.weight * 1.2}"`
                    }
                    if (ft.color) {
                        stroke_color_html                                           =   `stroke="${ft.color}"`
                    }

                    const minX                                                      =   abc.source_bounds.bl[0] - 1;
                    const width                                                     =   abc.source_bounds.d[0] + 2;
                    const minY                                                      =   abc.source_bounds.bl[1] - 1;
                    const height                                                    =   abc.source_bounds.d[1] + 2;

                    const centerX                                                   =   minX + (width / 2);

                    let svg                                                         =   `<svg style="width:100%;height:100%;" viewBox="${minX} ${minY} ${width} ${height}">
                                                                                            <path id="booth_item_cube" 
                                                                                                style="transform: scaleX(-1); transform-origin: ${centerX}px 0;"
                                                                                                vector-effect="non-scaling-stroke" 
                                                                                                d="${swf_geom.points_to_svg(abc.source)}" 
                                                                                                fill="${json.properties.feature_options.fillColor}" 
                                                                                                ${stroke_html} 
                                                                                                ${stroke_color_html}>
                                                                                            </path>
                                                                                        </svg>`;
                    
                    return svg;
                }
            </script>
            