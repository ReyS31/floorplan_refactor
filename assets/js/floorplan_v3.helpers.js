        // map generation
        function iterate_leaflet(callback=null){
            if(typeof window["L"] !== 'undefined'){
                if(typeof callback == 'function'){
                    setTimeout(function(){
                        callback()
                    },100)
                }
                // if(L.Control.MiniMap){
                // }
            }else{
                setTimeout(function(){
                    iterate_leaflet(callback)
                },10)
            }
        }
        function load_style_to_form(style_object,container){
            let default_object = {
                label:1,
                label_color:null,
                label_position:null,
                label_rotation:0,
                opacity:null,
                fillOpacity:null,
                fillColor:null,
                color:null,
                weight:null,
            }
            style_object = {...default_object,...style_object}
            $.each(style_object,function(k,v){
                if(v){
                    container.find(`[name=${k}]`).val(v)
                }
                if(["label_rotation","weight"].includes(k)){
                    container.find(`[name=${k}]`).val(v)
                }
            })
        }
        // --- Added: helpers for rotating/resizing via Item Details (no extra buttons) ---
function fp_rotatePoint(pt, center, degrees){
            const rad = (degrees * Math.PI) / 180;
            const cos = Math.cos(rad);
            const sin = Math.sin(rad);
            const x = pt.lng - center.lng;
            const y = pt.lat - center.lat;
            return {
                lat: (y * cos - x * sin) + center.lat,
                lng: (x * cos + y * sin) + center.lng
            };
}

function fp_flattenLatLngs(latlngs){
            if(!Array.isArray(latlngs)) return [];
            if(latlngs.length && latlngs[0] && typeof latlngs[0].lat === "number") return latlngs;
            let out = [];
            latlngs.forEach(function(v){
                out = out.concat(fp_flattenLatLngs(v));
            });
            return out;
}

// Returns "real" width/height in meters along the item's own axes (rotation compensated)
function fp_getDimensions(feature){
            if(!feature || typeof feature.getBounds !== "function" || typeof feature.getLatLngs !== "function"){
                return {width:0,height:0};
            }
            const rotation = (feature.attributes && feature.attributes.data && (feature.attributes.data.rotation*1)) ? (feature.attributes.data.rotation*1) : 0;
            const bounds = feature.getBounds();
            const center = bounds.getCenter();

            const pts = fp_flattenLatLngs(feature.getLatLngs());
            if(!pts.length){
                return {width:0,height:0};
            }

            const unrot = rotation ? pts.map(function(p){ return fp_rotatePoint(p, center, -rotation); }) : pts;

            let minX = Infinity, maxX = -Infinity, minY = Infinity, maxY = -Infinity;
            unrot.forEach(function(p){
                if(p.lng < minX) minX = p.lng;
                if(p.lng > maxX) maxX = p.lng;
                if(p.lat < minY) minY = p.lat;
                if(p.lat > maxY) maxY = p.lat;
            });

            return {
                width: Math.abs(maxX - minX),
                height: Math.abs(maxY - minY)
            };
}

        function ensure_floorplan_nav_controls(){
            // Single fixed navigation control for the Leaflet floorplan (bottom-right).
            // - No draggable overlay appended to <body>
            // - Lives inside the map container (so it disappears when leaving the floorplan screen)
            // - Safe to call multiple times and on SPA re-entry

            // Remove legacy floating panel if it exists (older implementation)
            try{
                var legacy = document.getElementById('tm-fp-nav');
                if(legacy){ legacy.remove(); }
            }catch(e){}

            var w = window;

            function getFloorplan(){
                if(w.swf_map && w.swf_map.map){ return w.swf_map; }
                try{
                    var $ = w.jQuery || w.$;
                    if(!$){ return null; }
                    var $fp = $('.swf_floorplan').first();
                    if($fp.length){
                        var fp = $fp.data('swf_floorplan');
                        if(fp && fp.map){ return fp; }
                    }
                }catch(e){}
                return null;
            }

            var fp = getFloorplan();
            if(!fp || !fp.map){ return false; }
            var map = fp.map;

            var mapEl = null;
            try{ mapEl = (typeof map.getContainer === 'function') ? map.getContainer() : map._container; }catch(e){}
            if(!mapEl){ return false; }

            // If already present on this map container, do nothing.
            try{
                if(mapEl.querySelector && mapEl.querySelector('.fp-nav-controls')){ return true; }
            }catch(e){}

            // Styles (inject once)
            (function injectStyles(){
                if(document.getElementById('fp-nav-controls-css')) return;
                var css = `
                    .fp-nav-controls.leaflet-control{
                        pointer-events:auto;
                        margin-right:12px !important;
                        margin-bottom:12px !important;
                        border:none !important;
                        background:none !important;
                        box-shadow:none !important;
                        display:block;
                        clear:both;
                        z-index:1000;
                    }
                    .fpnav-grid{
                        display:grid;
                        grid-template-columns:repeat(3, 36px);
                        grid-template-rows:repeat(3, 36px);
                        gap:8px;
                        padding:8px;
                    }
                    .fpnav-btn{
                        width:36px;height:36px;
                        border-radius:50%;
                        border:0;
                        background:#fff;
                        color:#1a1f2a;
                        font-size:18px;
                        font-weight:700;
                        cursor:pointer;
                        box-shadow:0 4px 10px rgba(0,0,0,0.2);
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        transition:all 0.1s ease-in-out;
                        user-select:none;
                        padding:0;
                    }
                    .fpnav-btn:hover{ background:#f3f7ff; color:#007bff; box-shadow:0 6px 14px rgba(0,0,0,0.25); }
                    .fpnav-btn:active{ transform:scale(0.92); }
                `;
                var s = document.createElement('style');
                s.id = 'ensure_floorplan_nav_controlsfp-nav-controls-css';
                s.textContent = css;
                document.head.appendChild(s);
            })();

            function getStepSize(){
                try{
                    if(map && typeof map.getSize === 'function'){
                        var s = map.getSize();
                        if(s && s.x && s.y){
                            return Math.max(90, Math.min(160, Math.round(Math.min(s.x, s.y) * 0.18)));
                        }
                    }
                }catch(e){}
                return 120;
            }

            function zoomExtent(){
                try{
                    if(fp.warp_util && fp.warp_util.target_bounds && w.swf_geom && typeof w.swf_geom.swap_vertices === 'function'){
                        var tl = w.swf_geom.swap_vertices(fp.warp_util.target_bounds.tl);
                        var br = w.swf_geom.swap_vertices(fp.warp_util.target_bounds.br);
                        map.fitBounds([tl, br]);
                    }else if(map && map.getBounds && map.fitBounds){
                        map.fitBounds(map.getBounds());
                    }
                }catch(e){}
            }

            function panBy(dx,dy){
                try{
                    if(map && typeof map.panBy === 'function'){
                        map.panBy([dx, dy], { animate:true });
                    }
                }catch(e){}
            }

            function zoomBy(delta){
                try{
                    if(!map) return;
                    if(delta > 0 && typeof map.zoomIn === 'function') map.zoomIn();
                    else if(delta < 0 && typeof map.zoomOut === 'function') map.zoomOut();
                    else if(map.getZoom && map.setZoom) map.setZoom(map.getZoom() + delta);
                }catch(e){}
            }

            function ensureCorner(){
                var ctl = null;
                try{ ctl = mapEl.querySelector('.leaflet-control-container'); }catch(e){ ctl = null; }
                if(!ctl){
                    ctl = document.createElement('div');
                    ctl.className = 'leaflet-control-container';
                    mapEl.appendChild(ctl);
                }
                var corner = null;
                try{ corner = ctl.querySelector('.leaflet-bottom.leaflet-right'); }catch(e){ corner = null; }
                if(!corner){
                    corner = document.createElement('div');
                    corner.className = 'leaflet-bottom leaflet-right';
                    ctl.appendChild(corner);
                }
                return corner;
            }

            var corner = ensureCorner();

            var container = document.createElement('div');
            container.className = 'fp-nav-controls leaflet-control';
            container.setAttribute('aria-label','floorplan navigation controls');

            // Prevent map interactions from hijacking clicks
            (function stopLeafletPropagation(el){
                var stop = function(e){
                    try{ e.stopPropagation(); }catch(_){}
                    // Prevent map drag start on touch / pointer
                    if(e && (e.type === 'pointerdown' || e.type === 'touchstart' || e.type === 'mousedown')){
                        try{ e.preventDefault(); }catch(_){}
                    }
                };
                ['mousedown','dblclick','touchstart','pointerdown','wheel'].forEach(function(evt){
                    el.addEventListener(evt, stop, { passive:false });
                });
            })(container);

            var grid = document.createElement('div');
            grid.className = 'fpnav-grid';
            container.appendChild(grid);

            function createBtn(txt, label){
                var b = document.createElement('button');
                b.type = 'button';
                b.className = 'fpnav-btn';
                b.textContent = txt;
                b.setAttribute('aria-label', label || txt);
                return b;
            }

            var bUp    = createBtn('⌃','pan up');
            var bDown  = createBtn('⌄','pan down');
            var bLeft  = createBtn('‹','pan left');
            var bRight = createBtn('›','pan right');
            var bPlus  = createBtn('+','zoom in');
            var bMinus = createBtn('−','zoom out');
            var bExt   = createBtn('•','zoom extent');

            // Layout: [ ] [up]   [+]
            //         [<] [•]    [>]
            //         [ ] [down] [−]
            grid.appendChild(document.createElement('div'));
            grid.appendChild(bUp);
            grid.appendChild(bPlus);

            grid.appendChild(bLeft);
            grid.appendChild(bExt);
            grid.appendChild(bRight);

            grid.appendChild(document.createElement('div'));
            grid.appendChild(bDown);
            grid.appendChild(bMinus);

            bUp.onclick    = function(){ var s=getStepSize(); panBy(0, -s); };
            bDown.onclick  = function(){ var s=getStepSize(); panBy(0,  s); };
            bLeft.onclick  = function(){ var s=getStepSize(); panBy(-s, 0); };
            bRight.onclick = function(){ var s=getStepSize(); panBy( s, 0); };
            bPlus.onclick  = function(){ zoomBy( 1); };
            bMinus.onclick = function(){ zoomBy(-1); };
            bExt.onclick   = function(){ zoomExtent(); };

            // Keyboard arrows pan only while hovering this control (single global handler)
            container.addEventListener('mouseenter', function(){
                w.__toddoo_fpnav_active = { map: map, fp: fp, step: getStepSize };
            });
            container.addEventListener('mouseleave', function(){
                if(w.__toddoo_fpnav_active && w.__toddoo_fpnav_active.map === map){
                    w.__toddoo_fpnav_active = null;
                }
            });

            if(!w.__toddoo_fpnav_keybound){
                w.__toddoo_fpnav_keybound = true;
                w.addEventListener('keydown', function(e){
                    var st = w.__toddoo_fpnav_active;
                    if(!st || !st.map || !st.fp) return;

                    // Map must still be in DOM (SPA navigation safety)
                    try{
                        var c = (typeof st.map.getContainer === 'function') ? st.map.getContainer() : st.map._container;
                        if(!c || !document.body.contains(c)){
                            w.__toddoo_fpnav_active = null;
                            return;
                        }
                    }catch(_){}

                    var step = 120;
                    try{ step = (typeof st.step === 'function') ? st.step() : 120; }catch(_){}
                    var use = e.shiftKey ? Math.round(step * 0.5) : step;

                    if(e.key === 'ArrowUp') { e.preventDefault(); try{ st.map.panBy([0,-use],{animate:true}); }catch(_){ } }
                    else if(e.key === 'ArrowDown') { e.preventDefault(); try{ st.map.panBy([0,use],{animate:true}); }catch(_){ } }
                    else if(e.key === 'ArrowLeft') { e.preventDefault(); try{ st.map.panBy([-use,0],{animate:true}); }catch(_){ } }
                    else if(e.key === 'ArrowRight') { e.preventDefault(); try{ st.map.panBy([use,0],{animate:true}); }catch(_){ } }
                    else if(e.key === '+' || e.key === '=') { e.preventDefault(); try{ st.map.zoomIn(); }catch(_){ } }
                    else if(e.key === '-' || e.key === '_') { e.preventDefault(); try{ st.map.zoomOut(); }catch(_){ } }
                    else if(e.key === 'Enter') { e.preventDefault(); 
                        try{
                            var fp2 = st.fp;
                            if(fp2 && fp2.warp_util && fp2.warp_util.target_bounds && w.swf_geom && typeof w.swf_geom.swap_vertices === 'function'){
                                var tl = w.swf_geom.swap_vertices(fp2.warp_util.target_bounds.tl);
                                var br = w.swf_geom.swap_vertices(fp2.warp_util.target_bounds.br);
                                st.map.fitBounds([tl, br]);
                            }else{
                                st.map.fitBounds(st.map.getBounds());
                            }
                        }catch(_){}
                    }
                }, { passive:false });
            }

            corner.appendChild(container);
            return true;
        }
// Rotate to an absolute angle (degrees) without extra UI buttons
function fp_rotateFeatureToAngle(feature, newAngle){
            if(!feature || !feature.attributes || !feature.attributes.data) return;
            const oldAngle = (feature.attributes.data.rotation*1) ? (feature.attributes.data.rotation*1) : 0;
            const delta = (newAngle*1) - oldAngle;
            if(!delta) {
                feature.attributes.data.rotation = newAngle*1;
                return;
            }

            const center = feature.getBounds().getCenter();
            const latlngs = feature.getLatLngs();

            function rotateNested(arr){
                if(!Array.isArray(arr)) return arr;
                if(arr.length && arr[0] && typeof arr[0].lat === "number"){
                    return arr.map(function(p){ return fp_rotatePoint(p, center, delta); });
                }
                return arr.map(rotateNested);
            }

            feature.setLatLngs(rotateNested(latlngs));
            feature.attributes.data.rotation = newAngle*1;

            swf_map.recalc_geometry(feature);

            // keep stored width/height aligned with the item's axes
            const dims = fp_getDimensions(feature);
            feature.attributes.data.width  = dims.width;
            feature.attributes.data.height = dims.height;

            swf_map.move_label({l:feature,point_address:true});
}

// Resize to absolute width/height (meters) along the item's axes (rotation compensated)
function fp_resizeFeatureToWidthDepth(feature, targetWidth, targetHeight){
            if(!feature || !feature.attributes || !feature.attributes.data) return;
            const w = targetWidth*1;
            const h = targetHeight*1;
            if(isNaN(w) || isNaN(h) || w <= 0 || h <= 0) return;

            const rotation = (feature.attributes.data.rotation*1) ? (feature.attributes.data.rotation*1) : 0;
            const center = feature.getBounds().getCenter();
            const current = fp_getDimensions(feature);
            if(!current.width || !current.height) return;

            const sx = w / current.width;
            const sy = h / current.height;

            const latlngs = feature.getLatLngs();

            function resizeNested(arr){
                if(!Array.isArray(arr)) return arr;
                if(arr.length && arr[0] && typeof arr[0].lat === "number"){
                    return arr.map(function(p){
                        const unrot = rotation ? fp_rotatePoint(p, center, -rotation) : p;
                        const x = unrot.lng - center.lng;
                        const y = unrot.lat - center.lat;
                        const scaled = { lat: center.lat + (y * sy), lng: center.lng + (x * sx) };
                        return rotation ? fp_rotatePoint(scaled, center, rotation) : scaled;
                    });
                }
                return arr.map(resizeNested);
            }

            feature.setLatLngs(resizeNested(latlngs));
            swf_map.recalc_geometry(feature);

            // store what the user entered (physical booth size)
            feature.attributes.data.width  = w;
            feature.attributes.data.height = h;

            swf_map.move_label({l:feature,point_address:true});
}
// --- End helpers ---

function load_dimension_to_form(dimension_object,container){
            let default_object = {
                x:null,
                y:null,
                width:null,
                height:null,      // depth input uses name="height"
                depth:null,       // kept for compatibility
                rotation:0,
                ceil:0,
                floor:0,
                area:null,
                reduction:0,
                surface:null,
                elevation:0,
                start_angle:null,
                end_angle:null,
                side:null,
                length:null,
                neighbor_type:"",
                lock_neighbor_type:0,
            }
            dimension_object = {...default_object,...dimension_object}

            // compute true width/height from geometry (rotation compensated)
            try{
                if(dimension_object.layer && (dimension_object.id || dimension_object.id*1==0)){
                    let f = swf_map.get_feature(dimension_object.layer, dimension_object.id);
                    if(f && f.layer){
                        const dims = fp_getDimensions(f.layer);
                        if(isFinite(dims.width) && isFinite(dims.height)){
                            dimension_object.width  = dims.width;
                            dimension_object.height = dims.height;
                        }
                    }
                }
            }catch(e){}

            // map depth<->height
            if((dimension_object.height == null || dimension_object.height === "") && dimension_object.depth != null){
                dimension_object.height = dimension_object.depth;
            }
            dimension_object.depth = dimension_object.height;

            // surface = area - reduction
            dimension_object.surface = (dimension_object.area*1 || 0) - (dimension_object.reduction*1 || 0)

            $.each(dimension_object,function(k,v){
                let target = container.find(`[name=${k}]`)
                if(!target.length) return;

                // do not overwrite non-numeric fields with 0.00
                if(v === null || v === undefined || v === "") return;

                // selects (neighbor type) etc
                if(target.is("select")){
                    target.val(v)
                    return;
                }

                let num = v*1
                if(isNaN(num)) return;
                // Only fixed decimals on meter-based fields; keep rotation readable
                if(["x","y","length","area","width","height","depth","reduction","surface","elevation","ceil","floor"].includes(k)){
                    target.val(num.toFixed(2))
                }else{
                    target.val(num)
                }
            })

            if(dimension_object.layer == "booth"){
                container.find(`[name='neighbor_type']`).val(dimension_object.neighbor_type)
                container.find(`[name='lock_neighbor_type']`).val(dimension_object.lock_neighbor_type)
                if(!(dimension_object.lock_neighbor_type)){
                    container.find(`[name='lock_neighbor_type']`).val(0)
                }
            }
        }
        function load_layer_style_from_form(layer_name,save=false){
            let default_object = {
                label:1,
                label_color:null,
                label_position:null,
                label_rotation:0,
                opacity:null,
                fillOpacity:null,
                fillColor:null,
                color:null,
                weight:null,
            }
            let style_object = {}
            $.each(default_object,function(k,v){
                let target = $(`[layer='${layer_name}']:not([item]) [name='${k}']`)
                if(target.length>0){
                    if(target.val()!=null && target.val()!=""){
                        style_object[k] = target.val()
                    }
                }
            })
            let layer = swf_map.layers[layer_name]
            if(layer){
                swf_map.style_layer(layer_name,style_object)
                if(save){
                    layer.feature_options = style_object
                    layer.attributes.data.feature_options = style_object
                }
            }
        }
        function load_item_style_from_form(layer_name,id){
            let default_object = {
                label:1,
                label_color:null,
                label_position:null,
                label_rotation:0,
                opacity:null,
                fillOpacity:null,
                fillColor:null,
                color:null,
                weight:null,
                image:null,
            }
            let style_object = {}
            $.each(default_object,function(k,v){
                let target = $(`[layer='${layer_name}'][item='${id}'] [name='${k}']`)
                if(target.length>0){
                    if(target.val()!=null && target.val()!=""){
                        style_object[k] = target.val()
                    }
                }
            })
            let layer = swf_map.get_feature(layer_name,id)
            if(layer){
                let new_style = {...layer.layer.attributes.data.feature_options,...style_object}
                layer.layer.attributes.data.feature_options = new_style
                if($(`[layer='${layer_name}'][item='${id}'] [name='override']`).val()==1){
                    layer.layer.attributes.data.feature_options_override = new_style
                }
                $.each(style_object,function(k,v){
                    swf_map.style_feature(layer.layer,k,v)
                })
                if(layer.layer.attributes.data.image){
                    let overlay_image = $(`[layer='${layer_name}'][item='${id}']`).find('.draw_image').data('real_image')
                    if(overlay_image){
                        layer.layer.attributes.data.image.image = overlay_image
                        swf_map.add_base_image(layer.layer.attributes.data.image)
                    }
                }
            }
        }
        function render_style(){
            return `<div class="col s12 valign-wrapper">
                <div class="valign-wrapper" style="flex-grow:1">
                    Enable Label
                </div>
                <div style="width:50%;">
                    <select class="browser-default" name="label" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                        <option value="1" selected>Yes</option>
                        <option value="0">No</option>
                    </select>
                </div>
            </div>
            <div class="col s12 valign-wrapper">
                <div class="valign-wrapper" style="flex-grow:1">
                    Label Color
                </div>
                <div style="width:50%;">
                    <input type="color" class="browser-default" name="label_color" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                </div>
            </div>
            <div class="col s12 valign-wrapper">
                <div class="valign-wrapper" style="flex-grow:1">
                    Label Position
                </div>
                <div style="width:50%;">
                    <select class="browser-default" name="label_position" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                        <option value="top left">Top Left</option>
                        <option value="middle center">Middle Center</option>
                        <option value="top center">Top Center</option>
                        <option value="top right">Top Right</option>
                        <option value="middle right">Middle Right</option>
                        <option value="bottom right">Bottom Right</option>
                        <option value="bottom center">Bottom Center</option>
                        <option value="bottom left">Bottom Left</option>
                        <option value="middle left">Middle Left</option>
                    </select>
                </div>
            </div>
            <div class="col s12 valign-wrapper">
                <div class="valign-wrapper" style="flex-grow:1">
                    Label Rotation
                </div>
                <div style="width:50%;">
                    <input type="number" step="0.01" min="-360" max="360" class="browser-default" name="label_rotation" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                </div>
            </div>
            <div class="col s12 valign-wrapper">
                <div class="valign-wrapper" style="flex-grow:1">
                    Opacity
                </div>
                <div style="width:50%;">
                    <input type="number" step="0.01" min="0" max="0" class="browser-default" name="opacity" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                </div>
            </div>
            <div class="col s12 valign-wrapper">
                <div class="valign-wrapper" style="flex-grow:1">
                    Background Color
                </div>
                <div style="width:50%;">
                    <input type="color" class="browser-default" name="fillColor" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                </div>
            </div>
            <div class="col s12 valign-wrapper">
                <div class="valign-wrapper" style="flex-grow:1">
                    Background Opacity
                </div>
                <div style="width:50%;">
                    <input type="number" step="0.01" min="0" max="1" class="browser-default" name="fillOpacity" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                </div>
            </div>
            <div class="col s12 valign-wrapper">
                <div class="valign-wrapper" style="flex-grow:1">
                    Stroke Color
                </div>
                <div style="width:50%;">
                    <input type="color" class="browser-default" name="color" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                </div>
            </div>
            <div class="col s12 valign-wrapper">
                <div class="valign-wrapper" style="flex-grow:1">
                    Stroke Width
                </div>
                <div style="width:50%;">
                    <select class="browser-default" name="weight" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                        <option value="0">None</option>
                        <option value="1">Thin</option>
                        <option value="2">Normal</option>
                        <option value="3">Thick</option>
                    </select>
                </div>
            </div>
            <div class="col s12 valign-wrapper">
                <div class="valign-wrapper" style="flex-grow:1">
                    Override Style
                </div>
                <div style="width:50%;">
                    <select class="browser-default" name="override" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                        <option value="0">No</option>
                        <option value="1">Yes</option>
                    </select>
                </div>
            </div>`
        }
        function launch_style_layer(layer_name){
            let layer_alias = swf_map.layers[layer_name].alias
            let format_html = `<div>
                <div class="row z-depth-1" layer="${layer_name}" style="gap:0;width:300px;z-index:100001;border-radius:2vmin;padding:1vmin;background-color:white;">
                    <div class="col s12 h3" style="display:flex;gap:1rem;">
                        <div class="valign-wrapper">
                            <span class="material-symbols-outlined">palette</span>
                        </div>
                        <div class="valign-wrapper" style="flex-grow:1;">
                            Layer Style ${layer_alias}
                        </div>
                        <div class="valign-wrapper" onclick="swf_map.remove_panel('style_layer_panel')">
                            <span class="material-symbols-outlined">close</span>
                        </div>
                    </div>
                    <div class="col s12" style="padding-bottom:0.5rem;margin-bottom:0.5rem;border-bottom:1px solid black;">
                    </div>
                    <div class="col s12">
                        <div class="row" style="gap:0 1rem;">
                            ${render_style()}
                            <div class="col s12 valign-wrapper" style="justify-content:end;margin:1rem 0;gap:1rem;">
                                <div class="but btn-small apply_layer_style" onclick="load_layer_style_from_form('${layer_name}')">Apply to Current</div>
                                <div class="but btn-small apply_layer_style" onclick="load_layer_style_from_form('${layer_name}',true);">Apply to All</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>`
            format_html = $(format_html)
            let group = swf_map.layers[layer_name]
            if(group){
                let data = group.attributes.data
                swf_map.add_panel({
                    text:format_html,
                    position:"bottom left",
                    id:"style_layer_panel",
                    duration:0,
                })
                setTimeout(function(){
                    load_style_to_form(data.feature_options,$(`#style_layer_panel [layer='${layer_name}']`))
                },100)
            }
        }
        function render_floorplan_selector(data){
            let format_html = ""
            $.each(data,function(k,v){
                let settings = v.settings
                if(typeof settings == "string"){
                    settings = JSON.parse(settings)
                }
                let floorplan_bg = ""
                if(settings){
                    if(settings.thumbnail){
                        floorplan_bg = `background-image:url('${settings.thumbnail}');background-size:cover;background-position:center;background-repeat:no-repeat;`
                    }
                }
                if(v.show_flag==1){
                    format_html += `<div class="col s12" style="position:relative;order:${v.order};width:6vmin;height:6vmin;" floorplan="${v.id}" onmouseenter="if($('#floorplan_control_panel:visible').length==0){$(this).find('.floorplan_selector_text').addClass('show')}" onmouseleave="$(this).find('.floorplan_selector_text').removeClass('show')">
                        <div class="valign-wrapper floorplan_selector_text">
                            <div class="valign-wrapper">${v.name}</div>
                        </div>
                        <div class="valign-wrapper floorplan_selector_content ${(swf_map.floorplan_id == v.id?'active':'')}" style="cursor:pointer;${floorplan_bg}" onclick="switch_floorplan('${v.id}')"></div>
                    </div>`
                }
            })
            format_html = $(`<div style="display:none"><div id="floorplan_selector_panel" class="row" style="gap:1vmin 0;height:fit-content;">
            <style>
                .floorplan_selector_text{
                    position: absolute;
                    right: 0%;
                    top: 50%;
                    transform: translateY(-50%);
                    padding: 0.5vmin 4vmin 0.5vmin 2vmin;
                    border-radius:2vmin 0.5vmin 0.5vmin 2vmin;
                    white-space: nowrap;
                    background-color: white;
                    height: 4vmin;
                    opacity: 0;
                    transition:right .5s, opacity 1s;
                }
                .floorplan_selector_text.show{
                    right: 50%;
                    opacity: 1;
                }
                .floorplan_selector_content{
                    justify-content:center;
                    width:6vmin;
                    height:6vmin;
                    border-radius:100%;
                    background-color:var(--color_1);
                    position:absolute;
                }
                .floorplan_selector_content.active{
                    outline:0.5vmin solid var(--color_1);
                    outline-offset:-0.4vmin;
                }
            </style>
            ${format_html}
            </div></div>`)
            if(!(window['bring_floorplan_forward'])){
                format_html.find(".floorplan_selector_control").remove()
            }
            return format_html
        }
        function switch_floorplan(id){
            let n_id = String(id)
            $("#floorplan_selector_panel [floorplan]").removeClass("active")
            $(`#floorplan_selector_panel [floorplan='${id}']`).addClass("active")
            swf_map.destroy();
            swf_map = null
            init_floorplan(n_id)
        }
        function launch_floorplan_selector(data){
            swf_map.add_panel({
                text:render_floorplan_selector(data),
                position:"top right",
                id:"floorplan_selector",
                duration:0,
            })
        }
        function render_search_booth(){
            let format_html = `<div style="display:none"><div style="display:flex;gap:1vmin;">
                <div id="floorplan_search_booth" class="z-depth-1" style="z-index:100000;border-radius:2vmin;padding:1vmin;background-color:white;">
                    <div class="row">
                        <div class="col s12">
                            <input id="search_booth_input" type="text" class="browser-default" style="line-height:1;width:100%;padding:0.25rem 1rem;border-radius:1vh;border:1px solid black;" placeholder="Search booth">
                        </div>
                        <div class="col s12" id="search_booth_result_legend_container" style="display:none;">
                            <div>Legend</div>
                            <div id="search_booth_result_legend" style="display:none;gap:2vh;justify-content:center;"></div>
                        </div>
                        <div class="col s12" id="search_booth_result" style="display:none;max-height:75vh;overflow-y:scroll;">
                        </div>
                    </div>
                </div>
            </div>`
            format_html = $(format_html)
            setTimeout(function(){
                $("#search_booth_input").on("focus keydown",function(){
                    swf_map.edit = false
                })
                $("#search_booth_input").on("blur",function(){
                    swf_map.edit = true
                })
                $("#search_booth_input").on('change keyup',function(){
                    let tho = $(this)
                    if(tho.data('input_timer')){
                        clearTimeout(tho.data('input_timer'))
                    }
                    tho.data('input_timer',setTimeout(function(){
                        $("#search_booth_result,#search_booth_result_legend_container").hide()
                        $("#search_booth_result_legend").empty()
                        $("#search_booth_result").empty()
                        let legend_dict = {
                            "attention required":"Attention Required",
                            "available":"Available",
                            "breakdown":"Breakdown",
                            "constructed":"Constructed",
                            "in option":"In Option",
                            "inspected":"Inspected",
                            "sold":"Sold",
                            "supplier":"Supplier",
                        }
                        server({
                            action:"GET_BOOTH_LIST",
                            keyword:tho.val(),
                            floorplan_id:swf_map.floorplan_id,
                            event_id:swf_map.event_id,
                        },function(booths){
                            let legends = {}
                            if(tho.val()){
                                // swf_map.evaluate_logic_layer(`name;LIKE${tho.val()}`,'booth')
                                let data = {}
                                $.each(booths,function(index_booth,booth){
                                    let match_booth = swf_map.evaluate_logic_layer(`booth_id;EQ${booth.id}`,'booth')
                                    if(booth.customers instanceof Array){
                                        $.each(booth.customers,function(index_customer,customer){
                                            if(match_booth.length>0){
                                                if(!data.hasOwnProperty(booth.id)){
                                                    data[booth.id] = {
                                                        customer:{},
                                                        profile:{}
                                                    }
                                                }
                                                data[booth.id][customer.type][customer.id] = {...match_booth[0]}
                                                data[booth.id][customer.type][customer.id].customer_name = customer.name
                                            }
                                        })
                                    }else{
                                        if(match_booth){
                                            if(match_booth.length>0){
                                                if(!data.hasOwnProperty(booth.id)){
                                                    data[booth.id] = {
                                                        customer:{"EEE":{...match_booth[0]}},
                                                        profile:{}
                                                    }
                                                    data[booth.id].customer["EEE"] = {...match_booth[0]}
                                                    data[booth.id].customer["EEE"].customer_name = "-"
                                                }
                                            }
                                        }
                                    }
                                })
                                let booths_pop = []
                                $.each(data,function(k,v){
                                    if(Object.keys(v.profile).length > 0){
                                        $.each(v.profile,function(kt,vl){
                                            booths_pop.push(vl)
                                        })
                                    }
                                    if(Object.keys(v.customer).length > 0){
                                        $.each(v.customer,function(kt,vl){
                                            booths_pop.push(vl)
                                        })
                                    }
                                })
                                let regex = new RegExp(tho.val(),"i")
                                let scored = booths_pop.map(item => ({
                                  ...item,
                                  score: regex.test(item.customer_name)||regex.test(item.name) ? 1 : 0
                                }));
                                scored.sort((a, b) => b.score - a.score);
                                let sorted = scored.map(({score, ...rest}) => rest);
                                $.each(sorted,function(index_booth,booth){
                                    let booth_status = "available"
                                    if(booth.status){
                                        booth_status = booth.status
                                    }
                                    if(!(legends.hasOwnProperty(booth_status))){
                                        legends[booth_status] = {
                                            name:"Available",
                                            color:booth.feature_options.fillColor
                                        }
                                        if(legend_dict[booth_status]){
                                            legends[booth_status].name = legend_dict[booth_status]
                                        }
                                    }
                                    let html = `<div style="padding:1vh;cursor:pointer;" onclick="swf_map.highlight_feature('booth','${booth.id}');swf_map.zoom_to_feature('booth','${booth.id}');">
                                        <div style="display:grid;grid-template-columns:1rem auto max-content;border-bottom:1px solid black;gap:0.5rem;">
                                            <div style="background-color:${booth.feature_options.fillColor}"></div>
                                            <div>${booth.customer_name??"-"}</div>
                                            <div>${booth.name}</div>
                                        </div>
                                    </div>`
                                    html = $(html)
                                    html.data('data',booth)
                                    $("#search_booth_result").append(html)
                                })
                                $.each(legends,function(k,v){
                                    $("#search_booth_result_legend").append(`
                                    <div class="valign-wrapper" style="gap:0.5rem;">
                                        <div style="background-color:${v.color};height:1rem;width:1rem;border-radius:1rem;"></div>
                                        <div>${v.name}</div>
                                    </div>
                                    `)
                                })
                                $("#search_booth_result_legend").css({"display":"flex"})
                                $("#search_booth_result,#search_booth_result_legend_container").show()
                            }
                        })

                    },300))
                })
            },500)
            return format_html
        }

        (function() {
            'use strict';

            function injectStyles() {
                if (document.getElementById('fp-nav-controls-css')) return;
                var css = `
                    .fp-nav-controls.leaflet-control { 
                        pointer-events: auto; 
                        margin-right: 12px !important;
                        margin-bottom: 12px !important;
                        border: none !important; 
                        background: none !important;
                        box-shadow: none !important;
                        display: block;
                        clear: both;
                        z-index: 1000;
                    }
                    .fpnav-grid {
                        display: grid;
                        grid-template-columns: repeat(3, 36px);
                        grid-template-rows: repeat(3, 36px);
                        gap: 8px;
                        padding: 8px;
                    }
                    .fpnav-btn {
                        width: 36px; height: 36px;
                        border-radius: 50%;
                        border: 0;
                        background: #fff;
                        color: #1a1f2a;
                        font-size: 18px;
                        font-weight: 700;
                        cursor: pointer;
                        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        transition: all 0.1s ease-in-out;
                        user-select: none;
                        padding: 0;
                    }
                    .fpnav-btn:hover { background: #f3f7ff; color: #007bff; box-shadow: 0 6px 14px rgba(0,0,0,0.25); }
                    .fpnav-btn:active { transform: scale(0.92); }
                    .fpnav-empty { width: 36px; height: 36px; }
                `;
                var s = document.createElement('style');
                s.id = 'fp-nav-controls-css';
                s.textContent = css;
                document.head.appendChild(s);
            }

            // --- Action Helpers ---
            function zoomExtent(fp) {
                try {
                    var map = fp.map;
                    if (fp.warp_util && fp.warp_util.target_bounds && window.swf_geom) {
                        var tl = window.swf_geom.swap_vertices(fp.warp_util.target_bounds.tl);
                        var br = window.swf_geom.swap_vertices(fp.warp_util.target_bounds.br);
                        map.fitBounds([tl, br]);
                    } else {
                        map.fitBounds(map.getBounds());
                    }
                } catch (e) {}
            }

            function panBy(fp, dx, dy) {
                try { fp.map.panBy([dx, dy], { animate: true }); } catch (e) {}
            }

            function zoomBy(fp, delta) {
                try {
                    if (delta > 0) fp.map.zoomIn();
                    else fp.map.zoomOut();
                } catch (e) {}
            }

            function addControl(fp) {
                // STRICT CHECK: Ensure Leaflet, the Map, and the Map Container all exist
                if (!window.L || !fp || !fp.map || !fp.map.getContainer()) return false;
                if (window.__fp_nav_controls_added) return true;

                injectStyles();
                var L = window.L;
                var map = fp.map;
                var hover = false;

                var NavControl = L.Control.extend({
                    options: { position: 'bottomright' },
                    onAdd: function() {
                        var container = L.DomUtil.create('div', 'fp-nav-controls');
                        L.DomEvent.disableClickPropagation(container);
                        L.DomEvent.disableScrollPropagation(container);

                        var grid = document.createElement('div');
                        grid.className = 'fpnav-grid';

                        const createBtn = (txt, label) => {
                            var b = document.createElement('button');
                            b.type = 'button';
                            b.className = 'fpnav-btn';
                            b.textContent = txt;
                            b.setAttribute('aria-label', label);
                            return b;
                        };

                        var bUp = createBtn('⌃', 'pan up'), bDown = createBtn('⌄', 'pan down'),
                            bLeft = createBtn('‹', 'pan left'), bRight = createBtn('›', 'pan right'),
                            bPlus = createBtn('+', 'zoom in'), bMinus = createBtn('−', 'zoom out'),
                            bExt = createBtn('•', 'zoom extent');

                        grid.appendChild(document.createElement('div')); grid.appendChild(bUp); grid.appendChild(bPlus);
                        grid.appendChild(bLeft); grid.appendChild(bExt); grid.appendChild(bRight);
                        grid.appendChild(document.createElement('div')); grid.appendChild(bDown); grid.appendChild(bMinus);
                        
                        container.appendChild(grid);

                        const getStepSize = () => {
                            var s = map.getSize();
                            return s ? Math.max(90, Math.min(160, Math.round(Math.min(s.x, s.y) * 0.18))) : 120;
                        };

                        // Events
                        bUp.onclick = () => panBy(fp, 0, -getStepSize());
                        bDown.onclick = () => panBy(fp, 0, getStepSize());
                        bLeft.onclick = () => panBy(fp, -getStepSize(), 0);
                        bRight.onclick = () => panBy(fp, getStepSize(), 0);
                        bPlus.onclick = () => zoomBy(fp, 1);
                        bMinus.onclick = () => zoomBy(fp, -1);
                        bExt.onclick = () => zoomExtent(fp);

                        container.onmouseenter = () => { hover = true; };
                        container.onmouseleave = () => { hover = false; };

                        window.addEventListener('keydown', function(e) {
                            if (!hover) return;
                            var s = getStepSize();
                            var use = e.shiftKey ? Math.round(s * 0.5) : s;

                            if (e.key === 'ArrowUp') { e.preventDefault(); panBy(fp, 0, -use); }
                            else if (e.key === 'ArrowDown') { e.preventDefault(); panBy(fp, 0, use); }
                            else if (e.key === 'ArrowLeft') { e.preventDefault(); panBy(fp, -use, 0); }
                            else if (e.key === 'ArrowRight') { e.preventDefault(); panBy(fp, use, 0); }
                            else if (e.key === '+' || e.key === '=') { e.preventDefault(); zoomBy(fp, 1); }
                            else if (e.key === '-' || e.key === '_') { e.preventDefault(); zoomBy(fp, -1); }
                            else if (e.key === 'Enter') { e.preventDefault(); zoomExtent(fp); }
                        }, { passive: false });

                        return container;
                    }
                });

                map.addControl(new NavControl());
                window.__fp_nav_controls_added = true;
                return true;
            }

            function tryInit() {
                // Ensure swf_map and the map object inside it are initialized
                var fp = (window.swf_map && window.swf_map.map) ? window.swf_map : null;
                if (!fp) return false;
                
                return addControl(fp);
            }

            // Check frequently at first, then stop once added or time expires
            var tries = 0;
            var t = setInterval(function() {
                tries++;
                if (tryInit() || tries > 80) clearInterval(t);
            }, 250);
        })();
