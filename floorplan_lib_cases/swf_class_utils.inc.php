<?php
// floorplan_lib case: swf_class_utils

            ?>
            <script id="temp_script_<?= $name ?>">
                var swf_class_utils = class{
                    /*SWF_CLASS_UTILIS**
                        This is suplementary methods for ALL class DO include super() in the constructor
                        Example
                            class abc extends swf_class_utils{  OR var abc = class extends swf_class_utils{
                                constructor(){
                                    super()
                                }
                            }
                        Methods
                            get_methods()
                                RETURN Array of available methods of instance
                    *******/
                    constructor(params){

                    }
                    get_methods() {
                        let methods = [];
                        let proto = Object.getPrototypeOf(this);
                        while (proto) {
                            const names = Object.getOwnPropertyNames(proto).filter(name => {
                                return typeof this[name] === 'function' && name !== 'constructor';
                            });
                            methods.push(...names);
                            proto = Object.getPrototypeOf(proto);
                        }
                        return methods;
                    }
                    static generate_uuid(e="xxxxxxxx-xxxx-7xxx-yxxx-xxxxxxxxxxxx") {
                        var t = (new Date).getTime()
                          , o = e.replace(/[xy]/g, function(e) {
                            var o = (t + 16 * Math.random()) % 16 | 0;
                            return t = Math.floor(t / 16),
                            ("x" == e ? o : 3 & o | 8).toString(16)
                        });
                        return o
                    }
                }
            </script>
            