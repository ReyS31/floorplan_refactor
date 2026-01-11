<?php
// floorplan_lib case: fillPattern

            ?>
            <style id="temp_style_<?= $name ?>">
            </style>
            <script id="temp_script_<?= $name ?>">
                /** https://github.com/lwsu/leaflet-polygon-fillPattern/blob/master/leaflet-polygon.fillPattern.js */
                /** MODED By SwirfLabs Int. */
                (function (window, document, undefined) {

                if (L.Browser.svg) {
                    L.SVG.include({
                        _updateStyle: function (layer) {
                            var path = layer._path,
                                options = layer.options;

                            if (!path) { return; }

                            if (options.stroke) {
                                path.setAttribute('stroke', options.color);
                                path.setAttribute('stroke-opacity', options.opacity);
                                path.setAttribute('stroke-width', options.weight);
                                path.setAttribute('stroke-linecap', options.lineCap);
                                path.setAttribute('stroke-linejoin', options.lineJoin);

                                if (options.dashArray) {
                                    path.setAttribute('stroke-dasharray', options.dashArray);
                                } else {
                                    path.removeAttribute('stroke-dasharray');
                                }

                                if (options.dashOffset) {
                                    path.setAttribute('stroke-dashoffset', options.dashOffset);
                                } else {
                                    path.removeAttribute('stroke-dashoffset');
                                }
                            } else {
                                path.setAttribute('stroke', 'none');
                            }

                            if (options.fill) {
                                if (typeof(options.fill) == "string" && options.fill.match(/^url\(/)) {
                                    this.__fillPattern(layer);
                                }
                                else {
                                    path.setAttribute('fill', options.fillColor || options.color);
                                }
                                path.setAttribute('fill-opacity', options.fillOpacity);
                                path.setAttribute('fill-rule', options.fillRule || 'evenodd');
                            } else {
                                path.setAttribute('fill', 'none');
                            }
                        },

                        __fillPattern: function(layer) {
                            var path = layer._path,
                                options = layer.options;

                            if (!this._defs) {
                                this._defs = L.SVG.create('defs');
                                this._container.appendChild(this._defs);
                            }
                            var _img_url = options.fill.substring(5, options.fill.length-2);
                            var _ref_id = "fillPattern" + (Math.random() * Math.pow(10, 17) + Math.random() * Math.pow(10, 17));
                            var h = 1
                            var w = 1
                            if(options.hasOwnProperty('fillHeight')){
                                h = options.fillHeight
                            }
                            if(options.hasOwnProperty('fillWidth')){
                                w = options.fillWidth
                            }
                            _ref_id += new Date().getUTCMilliseconds();
                            var _p = document.getElementById(_ref_id);
                            if (!_p) {
                                _p = L.SVG.create('pattern');
                                _p.setAttribute('id', _ref_id);
                                _p.setAttribute('x', '0');
                                _p.setAttribute('y', '0');
                                _p.setAttribute('patternUnits', 'objectBoundingBox');
                                _p.setAttribute('patternContentUnits', 'objectBoundingBox');
                                _p.setAttribute('width', String(w));
                                _p.setAttribute('height', String(h));
                                var _rect = L.SVG.create('rect');
                                _rect.setAttribute('width', 1);
                                _rect.setAttribute('height', 1);
                                _rect.setAttribute('x', 0);
                                _rect.setAttribute('x', 0);
                                _rect.setAttribute('fill', options.fillColor || options.color);

                                _p.appendChild(_rect);
                                this._defs.appendChild(_p);

                                var _img = L.SVG.create('image');
                                _img.setAttribute('preserveAspectRatio', 'none');
                                _img.setAttribute('x', '0');
                                _img.setAttribute('y', '0');
                                _img.setAttributeNS('http://www.w3.org/1999/xlink', 'href', _img_url);
                                _img.setAttribute('width', String(w));
                                _img.setAttribute('height', String(h));
                                _p.appendChild(_img);
                            }
                            path.setAttribute('fill', "url(#"+_ref_id+")");
                        }
                    });
                }

                }(this, document));
            </script>
            