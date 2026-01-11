        var swf_floorplan = class extends swf_floorplan_main{
            /*SWF_FLOORPLAN_MAIN** Floorplan Edit Mode
                Extension of SWF_FLOORPLAN_MAIN

                Constructor
                    *control_pm_options : _Geoman_Options_
                    *cycle_mode : _Bool_ Cycle through modes on double click on items : default true
                    *delay_move : _Integer_ Length of delay before move is firing : default 200 OVERRIDE BY delay_move_radius
                    *delay_move_radius : _Integer_ Length (px) of buffer zone from click before move is firing : default 20 IGNORE delay_move
                
                Methods
                    init_edit()
                    empty_layer(layer_name)
                        Remove children from group layer
                    remove_layer(layer_name)
                        Remove layer from floorplan
                    draw({layer_name,type,*side,*start_degree,*end_degree})
                        Draw an item
                        layer_name : _String_ name of layer newlycreated item will be stored
                        type : _String_ ["polygon","rectangle","evenpolygon","circle","line","point","polycircle","clipcircle"] type of the drawing
                        *side : _Integer_ number of sides of evenpolygon
                        *start_degree : _Number_ angle of start
                        *end_degree : _Number_ angle of end
                    union({layers,*layer_name,*id,*data})
                        Union 2 features to become one
                        layers : _Array_of_Leaflet_Features_
                        *layer_name : _String_ name of destination layer of new feature
                        *id : _String_ ID of new feature
                        *data : _Object_ Attributes of new feature
                    add_svg(callback)
                        Add and execute UI to add SVG into floorplan
                        callback : _Callback_ {svgs,width,height}
                    remove_feature(feature)
                        remove an item
                        feature : _Leaflet_Feature_Item_
                    move_feature(feature,*d_lng,*d_lat,*snap)
                        move an item as much as variables
                        feature : _Leaflet_Feature_Item_
                        d_lng : _Number_ longitude distance to move
                        d_lng : _Number_ latitude distance to move
                        snap : _Boolean_ flag for snapping :default false
                    rotate_feature(feature,angle)
                        rotate an item
                        feature : _Leaflet_Feature_Item_
                        angle : _Number_ angle of rotation
                    paste_feature({layer,data={c,d,t},style,geometry})
                        paste an item definition to existing item
                        layer : _Leaflet_Feature_Item_
                        data : _Object_ {c,d,t} informations of target item
                            c : _XY_Array_ coordinate
                            d : _Object_ item attributes
                            t : _String_ ["polygon","rectangle","evenpolygon","circle","line","point","polycircle","clipcircle"] type of the source
                        style : _Boolean_ flag for if the copied item will also paste/duplicate it's style
                        geometry : _Boolean_ flag for if the copied item will also paste/duplicate it's geometry
                    duplicate_feature({data={c,d,t},*name,*layer_name,*id})
                        paste an item definition to existing item
                        layer : _Leaflet_Feature_Item_
                        data : _Object_ {c,d,t} informations of target item
                            c : _XY_Array_ coordinate
                            d : _Object_ item attributes
                            t : _String_ ["polygon","rectangle","evenpolygon","circle","line","point","polycircle","clipcircle"] type of the source
                        *layer_namme : _String_ layer name of newlycreated item will be put :default same as source if not then follow layer styling rule
                        *name : _String_ name of newlycreated item :default same as source
                        *id : _String_ id of newlycreated item :default same as source
                    group_selection_arrange(mode)
                        arrange items in group
                        mode : _String_ ["top","right","bottom","left"]
                    group_selection_align(alignment)
                        align items in group
                        alignment : _String_ ["left","right","center","top","bottom","middle"]
                    group_selection_apply_changes()
                    group_selection_destroy()
                    enable_snap_to_grid()
                    disable_snap_to_grid()
                    enable_snap_to_layer()
                    disable_snap_to_layer()
                    
                Properties
                    active_target : _Leaflet_Item_ CLicked item in edit mode
                    active_mode : _String_ ["move","resize","edit","rotate"] mode of current edit
                    evenpolygon_n : _Number_ number of points OR faces - 1 of evenpolygon
                    clip_circle_start : _Number_ angle of start
                    clip_circle_end : _Number_ angle of end
                    copy_clipboard : _Object_ {d,c,t} attribute data, center point, type
                    copy_style : _Boolean_ Flag for if the copied item will also paste/duplicate it's style
                    copy_geometry : _Boolean_ Flag for if the copied item will also paste/duplicate it's geometry

            *******/
            constructor(params){
                let default_params = {
                    control_pm_options:{
                        snapDistance: 20,
                        snapMiddle:true,
                        snapSegment: true,
                        position: 'topleft',
                        drawCircleMarker: false,
                        drawText:false,
                        rotateMode: false,
                        editMode: false,
                        dragMode: false,
                        cutPolygon: false,
                        removalMode: false,
                        drawMarker:false,
                        drawPolyline:false,
                        drawRectangle:false,
                        drawPolygon:false,
                        drawCircle:false,
                    },
                    edit:true,
                    quick_draw:null,
                    cycle_mode:false,
                    delay_move:200,
                    delay_move_radius:20,
                    default_mode:"edit",
                    snap_to_layer:false,
                    snap_layers:[],
                    snap_to_grid:false,
                    snap_grid:null,
                    with_indicator:true,
                    merge_callback: null,
                    shortcut_key:{
                        quit:"Escape",
                        copy:"KeyC",
                        paste:"KeyP",
                        show_measurements:"KeyT",
                        duplicate:"KeyD",
                        group_selection:"ShiftLeft",
                        edit_vertex:"KeyE",
                        move:"KeyM",
                        resize:"KeyS",
                        // rotate:"KeyR",
                        quick_draw:"KeyA",
                    },
                    edit:true,
                }
                params = {...default_params,...params}
                super(params)
                let swf_map = this
                swf_map.edit = params.edit
                swf_map.advance_calculation = true
                swf_map.copy_geometry = true
                swf_map.copy_style = true
                swf_map.focus = false
                swf_map.active_layer = "draw"
                swf_map.evenpolygon_n = 3
                swf_map.evenpolygon_target = null
                swf_map.is_moving = false
                swf_map.is_down = false
                swf_map.active_mode = null;
                swf_map.snap_to_layer = params.snap_to_layer
                swf_map.snap_to_grid = params.snap_to_grid
                swf_map.snap_layers = params.snap_layers
                swf_map.snap_grid = params.snap_grid
                swf_map.merge_callback = params.merge_callback
                if(params.default_mode == "edit"){
                    swf_map.init_edit()
                }
                window.removeEventListener("keyup",swf_floorplan.quit_eventListener)
            }
            static quit_eventListener(e){
                $(".swf_floorplan").each(function(k,v){
                    let floorplan = $(v).data().swf_floorplan
                    if(e.code == floorplan.params.shortcut_key.quit){
                        floorplan.mode_disable()
                    }
                })
            }
            empty_layer(layer_name){
                let floorplan = this
                if(floorplan.layers.hasOwnProperty(layer_name)){
                    if(floorplan.layers[layer_name].eachLayer){
                        floorplan.layers[layer_name].eachLayer((l)=>{
                            floorplan.remove_feature(l.getLayers()[0])
                        })
                    }
                }
            }
            remove_layer(layer_name){
                let floorplan = this
                if(floorplan.layers.hasOwnProperty(layer_name)){
                    if(floorplan.layers[layer_name].delete){
                        floorplan.empty_layer(layer_name)
                        floorplan.layers[layer_name].removeFrom(floorplan.map)
                        floorplan.layers[layer_name] = null
                        delete floorplan.layers[layer_name]
                        floorplan.params.element.trigger("swf_floorplan:remove_layer",[layer_name])
                    }
                }
            }
            union(params){
                let floorplan = this
                let default_params = {
                    layers:null,
                    layer_name:null,
                    id:null,
                    data:null,
                }
                params = {...default_params,...params}
                if(params.layer_name===null){
                    params.layer_name = params.layers[0].attributes.data.layer
                }
                if(params.id===null){
                    params.id = params.layers[0].attributes.data.id
                }
                let first_item = floorplan.get_feature(params.layer_name,params.id)
                if(first_item && params.data === null){
                    params.data = first_item.layer.attributes.data
                }
                if(params.data === null){
                    params.data = {}
                    if(params.layer_name!=null){
                        params.data.layer = params.layer_name
                        params.data.shape_type = "polygon"
                    }
                }
                let union_geom = swf_geom.union(floorplan.get_shape_type(params.layers[0]).xys[0],floorplan.get_shape_type(params.layers[1]).xys[0])
                if(union_geom){
                    if(union_geom.length>2){
                        params.data.geometry = [union_geom.map(swf_geom.swap_vertices)]
                        floorplan.remove_feature(params.layers[0])
                        floorplan.remove_feature(params.layers[1])
                        let n_feature = floorplan.add_feature(params.data)
                        if(n_feature){
                            floorplan.set_font_size_layer(n_feature.getLayers()[0])
                        }
                    }
                }
            }
            bring_feature_forward(params){
                let floorplan = this
                let default_params = {
                    feature:null,
                    id:null,
                    layer_name:null,
                }
                params = {...default_params,...params}
                if(params.feature === null && (params.id) && (params.layer_name)){
                    params.feature = floorplan.get_feature(layer_name,id).layer
                }
                params.layer_name = params.feature.attributes.data.layer
                params.id = params.feature.attributes.data.id
                
                let l = floorplan.get_feature(params.feature)
                let nl = L.layerGroup()
                nl.addLayer(l.layer)
                if(l.label){
                    nl.addLayer(l.label)
                }
                floorplan.layers[params.layer_name].removeLayer(l.parent_layer)
                floorplan.layers[params.layer_name].addLayer(nl)
                floorplan.layers[params.layer_name].ids[params.id] = floorplan.layers[params.layer_name].getLayerId(nl)
                floorplan.set_font_size_layer(l.layer);
            }
            bring_feature_backward(params){
                let floorplan = this
                let default_params = {
                    feature:null,
                    id:null,
                    layer_name:null,
                }
                params = {...default_params,...params}
                if(params.feature === null && (params.id) && (params.layer_name)){
                    params.feature = floorplan.get_feature(layer_name,id).layer
                }
                params.layer_name = params.feature.attributes.data.layer
                params.id = params.feature.attributes.data.id
                let l = floorplan.get_feature(params.feature)
                let nl = L.layerGroup()
                nl.addLayer(l.layer)
                if(l.label){
                    nl.addLayer(l.label)
                }
                let tmp_layers = [nl]
                floorplan.layers[params.layer_name].eachLayer(f=>{
                    if(f.getLayers()[0].attributes.data.id != params.id){
                        let tmp_l = L.layerGroup()
                        f.eachLayer((lf=>tmp_l.addLayer(lf)))
                        tmp_layers.push(tmp_l)
                    }
                })
                floorplan.layers[params.layer_name].clearLayers()
                $.each(tmp_layers,function(k,v){
                    floorplan.layers[params.layer_name].addLayer(v)
                    floorplan.layers[params.layer_name].ids[v.getLayers()[0].attributes.data.id] = floorplan.layers[params.layer_name].getLayerId(v)
                    floorplan.set_font_size_layer(v.getLayers()[0]);
                })
            }
            merge_feature(params){
                let floorplan = this
                let default_params = {
                    paths:[],
                    debug:false,
                }
                params = {...default_params,...params}
                let result = null
                let layers = []
                let layer_indices = []
                if(params.paths.length>0){
                    $.each(params.paths,function(kp,vp){
                        let ls = floorplan.search_feature({xy:vp})
                        $.each(ls,function(k,v){
                            if(!(layer_indices.includes(k))){
                                if(layers.length<2){
                                    layer_indices.push(k)
                                    layers.push(v)
                                }
                            }
                        })
                    })
                }
                result = floorplan.union({
                    layers:layers,
                })
                floorplan.mode_disable()
                floorplan.remove_panel("merge_feature")

                // newly added 2025 12 09
                if((typeof floorplan.merge_callback) === 'function'){
                    setTimeout(() => floorplan.merge_callback(), 200);
                }
            }
            draw(params=null){
                let floorplan = this
                let default_params = {
                    layer_name:floorplan.active_layer,
                    type:null,
                    sides:0,
                    start_degree:0,
                    end_degree:0,
                    continuous:false,
                    callback:null,
                }
                if(params === null){
                    params = {...default_params}
                }else if(typeof params === "string"){
                    params = {
                        ...default_params,
                        layer_name:params
                    }
                }else{
                    params = {...default_params,...params}
                }
                if(params.layer_name){
                    if(floorplan.layers[params.layer_name]){
                        floorplan.active_layer = params.layer_name
                        if(params.continuous){
                            floorplan.continuous = params
                        }
                    }
                }
                if(floorplan.layers[params.layer_name]){
                    if(floorplan.layers[params.layer_name].attributes.data.draw_mode.length>0){
                        if(params.type === null){
                            params.type = floorplan.layers[params.layer_name].attributes.data.draw_mode[0]
                        }else{
                            if(!floorplan.layers[params.layer_name].attributes.data.draw_mode.includes(params.type)){
                                params.type = null
                            }
                        }
                    }else{
                        params.type = null
                    }
                    if(params.type){
                        let initial_length = floorplan.layers[params.layer_name].getLayers().length
                        function iterate_layer_length(initial_length,layer_name,callback){
                            if(floorplan.layers[layer_name].getLayers().length>initial_length){
                                if(typeof callback == "function"){
                                    callback(layer_name,floorplan.layers[layer_name].getLayers()[floorplan.layers[layer_name].getLayers().length-1].getLayers()[0].attributes.data.id)
                                }
                            }else{
                                if(floorplan.active_mode == "draw"){
                                    setTimeout(function(){
                                        iterate_layer_length(initial_length,layer_name,callback)
                                    },100)
                                }
                            }
                        }
                        if(params.callback){
                            setTimeout(function(){
                                iterate_layer_length(initial_length,params.layer_name,params.callback)
                            },100)
                        }
                    }
                    floorplan.evenpolygon_n = 0;
                    floorplan.clip_circle = false;
                    floorplan.clip_circle_start = 0;
                    floorplan.clip_circle_end = 0;
                    switch(params.type){
                        case "point":
                            floorplan.mode_draw(params.continuous);
                            floorplan.map.pm.enableDraw('Marker');
                        break;
                        case "line":
                            floorplan.mode_draw(params.continuous);
                            floorplan.map.pm.enableDraw('Line');
                        break;
                        case "rectangle":
                            floorplan.mode_draw(params.continuous);
                            floorplan.map.pm.enableDraw('Rectangle');
                        break;
                        case "polygon":
                            floorplan.mode_draw(params.continuous);
                            floorplan.map.pm.enableDraw('Polygon');
                        break;
                        case "evenpolygon":
                            floorplan.mode_draw(params.continuous);
                            floorplan.evenpolygon_n = params.sides;
                            floorplan.map.pm.enableDraw('Circle');
                        break;
                        case "circle":
                        case "polycircle":
                            floorplan.mode_draw(params.continuous);
                            floorplan.map.pm.enableDraw('Circle');
                        break;
                        case "clipcircle":
                            floorplan.mode_draw(params.continuous);
                            floorplan.clip_circle = true;
                            floorplan.clip_circle_start = params.start_degree;
                            floorplan.clip_circle_end = params.end_degree;
                            floorplan.map.pm.enableDraw('Circle');
                        break;
                        default:
                            floorplan.mode_disable();
                        break;
                    }
                    window.addEventListener("keyup",swf_floorplan.quit_eventListener,{once:true})
                }
            }
            init_edit(){
                let floorplan = this
                floorplan.mode = "edit"
                floorplan.map.pm.addControls(floorplan.params.control_pm_options);
                floorplan.map.pm.setGlobalOptions({
                    markerStyle:floorplan.params.default_marker_options,
                })
                floorplan.snapDistance = L.PM.Utils.pxRadiusToMeterRadius(floorplan.params.control_pm_options.snapDistance,floorplan.map,{lat:0,lng:0})
                floorplan.active_mode = "select"
            }
            add_image_file(callback,ftype=null,return_svg_params=false){
                let allowable_formats = ["svg","jpg","jpeg","png"]
                if(ftype === null){
                    ftype = [...allowable_formats]
                }
                if(typeof ftype=="string"){
                    ftype = [ftype]
                }
                let type = []
                $.each(ftype,function(k,v){
                    if(allowable_formats.includes(v)){
                        type.push(v)
                    }
                })
                if(type.length==0){
                    type = [...allowable_formats]
                }
                type = ftype.map((v)=>{return (v.substr(0,1)=="."?v:"."+v)}).join(",")
                let floorplan = this
                let input = document.createElement("input")
                input.type = "file"
                input.accept = type
                $(input).trigger("click")
                $(input).on("change",function(){
                    let file = input.files[0]
                    let reader = new FileReader();
                    switch(file.name.toLowerCase().split(".").pop()){
                        case "svg":
                            reader.onload = function(e){
                                floorplan.add_svg(e.target.result,function(svg_params){
                                    if(return_svg_params){
                                        callback(svg_params)
                                    }else{
                                        swf_map.svg_to_image({
                                            ...svg_params,
                                            callback:callback
                                        })
                                    }
                                })
                                input.remove()
                                input = null
                            }
                            reader.readAsText(file);
                        break;
                        case "jpg":
                        case "jpeg":
                        case "png":
                            reader.onload = function(e){
                                callback(e.target.result)
                                input.remove()
                                input = null
                            }
                            reader.readAsDataURL(file);
                        break;
                    }
                    
                })
            }
            add_svg(svg_file,callback=null){
                let floorplan = this
                let parser = new DOMParser();
                let svgs = parser.parseFromString(svg_file, "image/svg+xml");
                let svg_element = $(svgs).find("g").eq(0).children().get(0)

                let target_poly = [...floorplan.warp_util.target]
                let svg_warp_util = null
                let svg_to_image_items = []
                let svg_to_layer_items = []
                let svgc = 0
                let c_width = 0
                let c_height = 0
                $(svgs).find("svg").each(function(k,v){
                    let svgid = "svg_"+Date.now()
                    if(v.id){
                        svgid = v.id
                    }
                    $("body").append($(v))
                    let dim = $(v).attr("viewBox").split(" ")
                    if(dim[2]*1>c_width){
                        c_width = dim[2]*1
                    }
                    if(dim[3]*1>c_height){
                        c_height = dim[3]*1
                    }
                    $(v).find("g>*,line,rect,circle,ellipse,polygon,polyline,marker,path").each(function(ky,vl){
                        let pts = swf_geom.svg_to_points({element:vl})
                        let paths = swf_geom.svg_to_points({element:vl,path_only:true})
                        if(pts){
                            let svg_to_image_object = {
                                points:pts,
                                paths:paths,
                            }
                            let svg_to_layer_object = {
                                points:pts
                            }
                            $.each(swf_floorplan_main.svg_a(),function(kc,vc){
                                if(vl.getAttribute(vc)){
                                    svg_to_layer_object[vc] = v.getAttribute(vc)
                                }
                                if($(vl).css(vc)){
                                    svg_to_image_object[vc] = $(vl).css(vc).replace("px","")
                                }
                            })
                            svg_to_image_items.push(svg_to_image_object)
                            svg_to_layer_items.push(svg_to_layer_object)
                        }
                    })
                    $(v).remove()
                })
                floorplan.add_svg_params = {
                    svgs:svg_to_image_items,
                    width:c_width,
                    height:c_height,
                }
                if(typeof callback == "function"){
                    callback(floorplan.add_svg_params)
                }
            }
            svg_to_layer(params){
                let floorplan = this
                let default_params = {
                    svgs:null,
                    callback:null,
                    width:null,
                    height:null,
                    layer_name:null,
                }
                params = {...default_params,...params}
                let min_w = Infinity
                let max_w = 0
                let min_h = Infinity
                let max_h = 0
                let a = true
                $.each(params.svgs,function(k,v){
                    let default_v = {
                        points:null,
                        svg:null,
                    }
                    v = {...default_v,...v}
                    if(v.points === null){
                        if(v.svg){
                            if(a){
                                a=false
                                
                            }
                            v.points = swf_geom.svg_to_points({element:v.svg})
                        }
                    }
                    params.svgs[k] = v
                    if(a){
                        a=false

                    }
                    let t = swf_geom.get_type(v.points)
                    let b = null
                    if(t.t == "polygon"){
                        b = swf_geom.get_shape_bounds({shape:t.xys[0]})
                    }else{
                        b = swf_geom.get_shape_bounds({shape:t.xys})
                    }
                    if(b){
                        if(b.max[0]>max_w && b.max[0]<Infinity){
                            max_w = b.max[0]
                        }
                        if(b.max[1]>max_h && b.max[1]<Infinity){
                            max_h = b.max[1]
                        }
                        if(b.min[0]<min_w && b.min[0]<Infinity && b.min[0]>0){
                            min_w = b.min[0]
                        }
                        if(b.min[1]<min_h && b.min[1]<Infinity && b.min[1]>0){
                            min_h = b.min[1]
                        }
                    }
                })
                // let source_geom = [
                //     [0,0],
                //     [max_w - min_w,0],
                //     [max_w - min_w,max_h - min_h],
                //     [0,max_h - min_h],
                // ]
                let source_geom = [
                    [0,0],
                    [params.width,0],
                    [params.width,params.height],
                    [0,params.height],
                ]
                let svg_warp_util = new swf_geom({source:source_geom,target:[...floorplan.warp_util.target],buffer:false,save:false})
                if(params.layer_name===null){
                    let n_id_layer = Date.now()
                    params.layer_name = "import_"+n_id_layer
                    swf_map.make_layer({
                        name:"import_"+n_id_layer,
                        alias:"Import "+n_id_layer,
                        ignore_callback:true,
                        set_font_size:false,
                        traversable:0,
                    })
                }
                let n_layer = floorplan.layers[params.layer_name].getLayers().length
                $.each(params.svgs,function(k,v){
                    let item_param = {
                        feature_options:{
                            weight:1,
                            stroke:"#000000",
                            opacity:1,
                        },
                        layer:params.layer_name,
                        label:false,
                        transform:false,
                        legacy:false,
                        clean:false,
                        id:(n_layer+k+1),
                        name:`Import #${(n_layer+k+1)}`,
                    }
                    let t = swf_geom.get_type(v.points)
                    let geom = []
                    switch(t.t){
                        case "point":
                            geom = [
                                v.points[0],
                                v.points[1]
                            ]
                            geom = swf_geom.swap_vertices(svg_warp_util.transform_shape({shape:[geom],affine:"affine"})[0])
                            item_param.shape_type = "point"
                        break;
                        case "line":
                            geom = v.points.map((xy)=>{
                                return [xy[0],xy[1]]
                            })
                            geom = svg_warp_util.transform_shape({shape:geom,affine:"affine"}).map(swf_geom.swap_vertices)
                            item_param.shape_type = "line"
                        break;
                        case "polygon":
                            geom = v.points.map((r)=>{
                                return svg_warp_util.transform_shape({
                                    shape:r.map((xy)=>{
                                        return [xy[0],xy[1]]
                                    }),
                                    affine:"affine"
                                }).map(swf_geom.swap_vertices)
                            })
                            item_param.shape_type = "polygon"
                        break;
                    }
                    item_param.geometry = geom
                    floorplan.add_feature(item_param)
                })
            }
            svg_to_image(params){
                let floorplan = this
                let default_params = {
                    width:null,
                    height:null,
                    svgs:null,
                    callback:null,
                    view:false,
                }
                params = {...default_params,...params}
                if($("#floorplan_canvas_cube").length==0){
                    let format_html = $(`<div id="floorplan_canvas_cube" style="overflow:auto;position:fixed;width:100vw;height:100vh;z-index:999999;top:0;left:0;background-color:white;opacity:0;">
                        <canvas id="floorplan_canvas">
                        </canvas>
                    </div>`)
                    $("body").append(format_html)
                }
                let canvas = $("#floorplan_canvas").get(0)
                let min_w = Infinity
                let max_w = 0
                let min_h = Infinity
                let max_h = 0
                canvas.width = params.width
                canvas.height = params.height
                let context = canvas.getContext("2d")
                context.fillStyle = "white";
                context.fillRect(0, 0, canvas.width, canvas.height);
                $.each(params.svgs,function(k,v){
                    let default_v = {
                        points:null,
                        paths:null,
                        svg:null,
                        width:null,
                        height:null,
                    }
                    v = {...default_v,...v}
                    let path = null
                    if(v.points === null){
                        if(v.svg){
                            v.points = swf_geom.svg_to_points({element:v.svg})
                            v.paths = swf_geom.svg_to_points({element:v.svg,path_only:true})
                        }
                    }
                    path = new Path2D(v.paths)
                    let t = swf_geom.get_type(v.points)
                    let b = null
                    if(t.t == "polygon"){
                        b = swf_geom.get_shape_bounds({shape:t.xys[0]})
                    }else{
                        b = swf_geom.get_shape_bounds({shape:t.xys})
                    }
                    if(b){
                        if(b.max[0]>max_w && b.max[0]<Infinity){
                            max_w = b.max[0]
                        }
                        if(b.max[1]>max_h && b.max[1]<Infinity){
                            max_h = b.max[1]
                        }
                        if(b.min[0]<min_w && b.min[0]<Infinity && b.min[0]>0){
                            min_w = b.min[0]
                        }
                        if(b.min[1]<min_h && b.min[1]<Infinity && b.min[1]>0){
                            min_h = b.min[1]
                        }
                    }
                    $.each(swf_floorplan_main.canvas_a(),function(kc,vc){
                        if(v.hasOwnProperty(vc)){
                            context[vc] = v[vc]
                        }
                    })
                    context.stroke(path)
                })
                let n_canvas = document.createElement("canvas")
                let n_w = 2048
                let n_h = (params.height / params.width) * 2048
                n_canvas.width = n_w
                n_canvas.height = n_h
                let n_context = n_canvas.getContext("2d")
                n_context.drawImage(canvas,0,0,params.width,params.height,0,0,n_w,n_h)
                if(typeof params.callback == "function"){
                    params.callback(n_canvas.toDataURL('image/png'))
                }
                if(params.view===false){
                    if($("#floorplan_canvas_cube").length>0){
                        $("#floorplan_canvas_cube").remove()
                    }
                }
            }
            mode_copy(){
                let floorplan = this
                if(floorplan.active_mode == "copy"){
                    floorplan.mode_disable()
                }else{
                    floorplan.active_mode = "copy"
                    floorplan.params.element.trigger("swf_floorplan:copy_start")
                    if(floorplan.params.with_indicator){
                        floorplan.add_panel({
                            text:`<div style="${floorplan.params.indicator_style}">Copy : Select Item</div>`,
                            id:'copy',
                            duration:0,
                        })
                    }
                }
            }
            mode_paste(){
                let floorplan = this
                if(floorplan.copy_clipboard){
                    floorplan.active_mode = "paste"
                    floorplan.params.element.trigger("swf_floorplan:paste_start")
                    if(floorplan.params.with_indicator){
                        floorplan.add_panel({
                            text:`<div style="${floorplan.params.indicator_style}">Click item tobe applied with data from clipboard</div>`,
                            id:'paste',
                            duration:0,
                        })
                    }
                }
            }
            mode_duplicate(){
                let floorplan = this
                if(floorplan.copy_clipboard){
                    floorplan.active_mode = 'duplicate'
                    floorplan.params.element.trigger("swf_floorplan:duplicate_start")
                    if(floorplan.params.with_indicator){
                        floorplan.add_panel({
                            text:`<div style="${floorplan.params.indicator_style}">Click anywhere to put duplicated item</div>`,
                            id:'duplicate',
                            duration:0,
                        })
                    }
                }
            }
            mode_merge_feature(){
                let floorplan = this
                floorplan.mode_disable()
                floorplan.empty_layer("swf_path_marker")
                floorplan.active_mode = "merge_feature"
                floorplan.active_layer = "swf_path_marker"
                floorplan.map.pm.enableDraw("Line")
                floorplan.add_panel({
                    id:"merge_feature",
                    text:`<div style="${floorplan.params.indicator_style}">Draw a line across two items</div>`,
                    duration:0,
                })
                floorplan.params.element.trigger("swf_floorplan:merge_feature")
            }
            mode_move_grid(){
                let floorplan = this
                floorplan.mode_disable()
                if(floorplan.params.with_indicator){
                    floorplan.add_panel({
                        id:"move_grid",
                        text:`<div style="${floorplan.params.indicator_style}">Draw line to move grid</div>`,
                        duration:0,
                    })
                }
                floorplan.active_mode = "move_grid"
                floorplan.active_layer = "move_grid"
                floorplan.map.pm.enableDraw("Line")
                floorplan.params.element.trigger("swf_floorplan:move_grid")
            }
            mode_draw(continuous=false){
                let floorplan = this
                floorplan.mode_disable(floorplan.active_layer,continuous)
                if(floorplan.params.with_indicator){
                    floorplan.add_panel({
                        id:"draw",
                        text:`<div style="${floorplan.params.indicator_style}">Drawing</div>`,
                        duration:0,
                    })
                }
                if(continuous===false){
                    floorplan.map.pm.disableDraw()
                }
                floorplan.active_mode = "draw"
                floorplan.active_layer = floorplan.active_layer
                floorplan.params.element.trigger("swf_floorplan:draw_start")
            }
            mode_select(layer_name=null){
                let floorplan = this
                floorplan.active_mode = "select"
                floorplan.active_layer = layer_name
            }
            trigger_from_select(triggers){
                if(typeof triggers == "string"){
                    triggers = [triggers]
                }
                let floorplan = this
                if(floorplan.active_target){
                    let shape_position = floorplan.get_shape_position(floorplan.active_target)
                    let new_e = {
                        latlng:{...shape_position.latlng},
                        originalEvent:{
                            screenX:shape_position.screenX,
                            screenX:shape_position.screenY,
                        },
                        target:floorplan.active_target,
                    }
                    $.each(triggers,function(k,v){
                        if(typeof floorplan.active_target.attributes.data.events[v] == "function"){
                            floorplan.active_target.attributes.data.events[v](new_e)
                        }else if(typeof floorplan["default_item_events_"+[v]] == "function"){
                            floorplan["default_item_events_"+[v]](new_e)
                        }
                    })
                }
            }
            mode_move(){
                let floorplan = this
                let ok_go = true
                if(floorplan.active_target){
                    if(floorplan.active_target.attributes.data.move === false){
                        ok_go = false
                    }
                }
                if(ok_go){
                    floorplan.remove_panel(["move","edit","resize","rotate"])
                    floorplan.active_mode = "move"
                    if(floorplan.params.with_indicator){
                        floorplan.add_panel({
                            id:"move",
                            text:`<div style="${floorplan.params.indicator_style}">Selection Mode : MOVE</div>`,
                            duration:0,
                        })
                    }
                    if(floorplan.active_target){
                        floorplan.remove_corners(false)
                        floorplan.trigger_from_select(["mousedown","mouseup"])
                    }
                }
            }
            mode_edit(){
                let floorplan = this
                let ok_go = true
                if(floorplan.active_target){
                    if(floorplan.active_target.attributes.data.edit === false){
                        ok_go = false
                    }
                }
                if(ok_go){
                    floorplan.remove_panel(["move","edit","resize","rotate"])
                    floorplan.active_mode = "edit"
                    if(floorplan.params.with_indicator){
                        floorplan.add_panel({
                            id:"edit",
                            text:`<div style="${floorplan.params.indicator_style}">Selection Mode : EDIT</div>`,
                            duration:0,
                        })
                    }
                    if(floorplan.active_target){
                        floorplan.remove_corners(false)
                        floorplan.trigger_from_select(["mousedown","mouseup"])
                    }
                }
            }
            mode_resize(){
                let floorplan = this
                let ok_go = true
                if(floorplan.active_target){
                    if(floorplan.active_target.attributes.data.resize === false){
                        ok_go = false
                    }
                }
                if(ok_go){
                    floorplan.remove_panel(["move","edit","resize","rotate"])
                    floorplan.active_mode = "resize"
                    if(floorplan.params.with_indicator){
                        floorplan.add_panel({
                            id:"resize",
                            text:`<div style="${floorplan.params.indicator_style}">Selection Mode : RESIZE</div>`,
                            duration:0,
                        })
                    }
                    if(floorplan.active_target){
                        floorplan.remove_corners(false)
                        floorplan.trigger_from_select(["mousedown","mouseup"])
                    }
                }
            }
            mode_rotate(){
                let floorplan = this
                let ok_go = true
                if(floorplan.active_target){
                    if(floorplan.active_target.attributes.data.rotate === false){
                        ok_go = false
                    }
                }
                if(ok_go){
                    floorplan.remove_panel(["move","edit","resize","rotate"])
                    floorplan.active_mode = "rotate"
                    if(floorplan.params.with_indicator){
                        floorplan.add_panel({
                            id:"rotate",
                            text:`<div style="${floorplan.params.indicator_style}">Selection Mode : ROTATE</div>`,
                            duration:0,
                        })
                    }
                    if(floorplan.active_target){
                        floorplan.remove_corners(false)
                        floorplan.trigger_from_select(["mousedown","mouseup"])
                    }
                }
            }
            edit_disable(e){
                let floorplan = this
                if(floorplan.active_target){
                    floorplan.map.pm.disableDraw()
                }
                floorplan.active_target = null
                if(floorplan.move_target){
                    floorplan.disable_move(e)
                }
                if(floorplan.resize_target){
                    floorplan.disable_resize(e)
                }
                if(floorplan.edit_target){
                    floorplan.disable_edit(e)
                }
                if(floorplan.rotate_target){
                    floorplan.disable_rotate(e)
                }
            }
            enable_move(e){
                let floorplan = this
                floorplan.edit_disable(e)
                floorplan.map.dragging.disable()
                if(e.target.attributes.data.move){
                    floorplan.move_target = e.target
                    floorplan.active_target = e.target
                    floorplan.move_target.initial_lat = e.latlng.lat
                    floorplan.move_target.initial_lng = e.latlng.lng
                    floorplan.move_target.d_lat = 0
                    floorplan.move_target.d_lng = 0
                    floorplan.move_target.initial_x = e.originalEvent.screenX
                    floorplan.move_target.initial_y = e.originalEvent.screenY
                    floorplan.move_enabled = true
                    let corner_events_obj = {}
                    $.each(["tl","tr","br","bl","tc","mr","bc","ml"],function(index,value){
                        corner_events_obj[value] = {}
                        $.each(floorplan.get_methods(),function(indexe,valuee){
                            if(valuee.match("default_corner_events_")){
                                let n_event = valuee.replace("default_corner_events_","").split("_").join(" ")
                                corner_events_obj[value][n_event] = floorplan[valuee]
                            }
                        })
                    })
                    floorplan.add_corners({
                        l:floorplan.move_target,
                        events:corner_events_obj,
                        pts:["tl","tr","br","bl"],
                        style:"box",
                    })
                }
                floorplan.next_mode = "resize"
            }
            disable_move(){
                let floorplan = this
                floorplan.remove_corners()
                floorplan.move_target = null
                floorplan.move_enabled = false
                floorplan.map.dragging.enable()
            }
            enable_resize(e){
                let floorplan = this
                floorplan.edit_disable(e)
                floorplan.map.dragging.disable()
                if(e.target.attributes.data.resize){
                    floorplan.resize_target = e.target
                    floorplan.active_target = e.target
                    if(floorplan.active_target.getLatLngs){
                        floorplan.resize_target.initial_lat = e.latlng.lat
                        floorplan.resize_target.initial_lng = e.latlng.lng
                        floorplan.resize_target.d_lat = 0
                        floorplan.resize_target.d_lng = 0
                        floorplan.resize_target.initial_x = e.originalEvent.screenX
                        floorplan.resize_target.initial_y = e.originalEvent.screenY
                        floorplan.resize_enabled = true
                        let corner_events_obj = {}
                        $.each(["tl","tr","br","bl","tc","mr","bc","ml"],function(index,value){
                            corner_events_obj[value] = {}
                            $.each(floorplan.get_methods(),function(indexe,valuee){
                                if(valuee.match("default_corner_events_")){
                                    let n_event = valuee.replace("default_corner_events_","").split("_").join(" ")
                                    corner_events_obj[value][n_event] = floorplan[valuee]
                                }
                            })
                        })
                        floorplan.add_corners({
                            l:floorplan.resize_target,
                            events:corner_events_obj,
                            rebuild:true,
                            style:"box",
                        })
                    }
                }
                floorplan.next_mode = "edit"
            }
            disable_resize(){
                let floorplan = this
                floorplan.remove_corners()
                floorplan.map.dragging.enable()
                floorplan.resize_target = null
                floorplan.resize_enabled = false
            }
            enable_edit(e){
                let floorplan = this
                floorplan.edit_disable(e)
                if(e.target.attributes.data.edit){
                    floorplan.edit_target = e.target
                    floorplan.active_target = e.target
                    floorplan.edit_enabled = true
                    floorplan.map.dragging.enable()
                    floorplan.edit_target.pm.enable({allowEditing:true,draggable:true,allowRemoval:true})
                }
                floorplan.next_mode = "rotate"
            }
            disable_edit(){
                let floorplan = this
                if(floorplan.edit_target){
                    floorplan.edit_target.pm.disable()
                }
                floorplan.edit_target = null
                floorplan.edit_enabled = false
            }
            enable_rotate(e){
                let floorplan = this
                floorplan.edit_disable(e)
                if(e.target.attributes.data.rotate){
                    floorplan.rotate_target = e.target
                    floorplan.active_target = e.target
                    floorplan.rotate_enabled = true
                    floorplan.map.dragging.enable()
                    if(floorplan.active_target.getLatLngs){
                        floorplan.rotate_target.pm.enableRotate()
                    }
                }
                floorplan.next_mode = "move"
            }
            disable_rotate(){
                let floorplan = this
                if(floorplan.rotate_target){
                    floorplan.rotate_target.pm.disableRotate()
                }
                floorplan.rotate_target = null
                floorplan.rotate_enabled = false
            }
            remove_feature(feature){
                let floorplan = this
                let layer = floorplan.get_feature(feature)
                let id = String(layer.layer.attributes.data.id)
                let layer_name = String(layer.layer.attributes.data.layer)
                let ok_delete = (layer.group_info.delete || layer.layer.attributes.data.delete)
                if(layer.group){
                    if(ok_delete){
                        let temp_data = JSON.parse(JSON.stringify(layer.layer.attributes.data))
                        id = String(layer.layer.attributes.data.id)
                        floorplan.hide_measurements()
                        if(layer.layer == floorplan.active_target){
                            floorplan.edit_disable()
                            floorplan.remove_corners()
                        }
                        if(layer.layer.attributes.data.image){
                            if(floorplan.base_image.hasOwnProperty(layer.layer.attributes.data.image.name)){
                                floorplan.base_image[layer.layer.attributes.data.image.name].removeFrom(floorplan.map)
                                delete floorplan.base_image[layer.layer.attributes.data.image.name]
                            }
                        }
                        let temp_overlaps = {}
                        if(layer.layer.attributes.data.overlaps){
                            if(Object.keys(layer.layer.attributes.data.overlaps).length>0){
                                temp_overlaps = {...JSON.parse(JSON.stringify(layer.layer.attributes.data.overlaps))}
                            }
                        }
                        layer.group.ids[id] = null
                        delete layer.group.ids[id]
                        floorplan.map.removeLayer(layer.parent_layer)
                        layer.group.removeLayer(layer.parent_layer)
                        $.each(temp_overlaps,function(layer_name_overlaps,layer_overlaps){
                            $.each(layer_overlaps,function(k,v){
                                floorplan.calc_overlaps(floorplan.get_feature(layer_name_overlaps,v).layer,false)
                            })
                        })
                        floorplan.params.element.trigger("swf_floorplan:remove_feature",[layer_name,id,temp_data])
                    }
                }
            }
            snap_feature(feature,move=true){
                let floorplan = this
                let d_x = Infinity
                let d_y = Infinity
                let snap_layer = floorplan.closest(feature)
                let c = Infinity
                let pt = null
                if(floorplan.snap_to_layer){
                    $.each(snap_layer.layers,function(k,v){
                        let v_t = floorplan.get_shape_type(v)
                        switch(v_t.t){
                            case "point":
                                let d = swf_geom.calc_distance([snap_layer.point,v_t.xys])
                                if(d<c){
                                    c = d
                                    pt = v_t.xys
                                }
                            break;
                            case "line":
                                $.each(v_t.xys,function(ky,vl){
                                    let d = swf_geom.calc_distance([snap_layer.point,vl])
                                    if(d<c){
                                        c = d
                                        pt = vl
                                    }
                                })
                            break;
                            case "polygon":
                                $.each(v_t.xys,function(ky,vl){
                                    $.each(vl,function(key,val){
                                        let d = swf_geom.calc_distance([snap_layer.point,val])
                                        if(d<c){
                                            c = d
                                            pt = val
                                        }
                                    })
                                })
                            break;
                        }
                    })
                    if(pt){
                        d_x = pt[0] - snap_layer.point[0]
                        d_y = pt[1] - snap_layer.point[1]
                    }
                }
                if(floorplan.snap_to_grid){
                    if(floorplan.snap_grid>0){
                        let target_grid = floorplan.grids["grid_"+floorplan.snap_grid]
                        let c_x = ((floorplan.warp_util.target_bounds.tl[0] - target_grid.getLayers()[0].getLatLngs()[0].lng) % floorplan.snap_grid)
                        let c_y = ((floorplan.warp_util.target_bounds.tl[1] - target_grid.getLayers()[0].getLatLngs()[0].lat) % floorplan.snap_grid)
                        let n_d_x = (snap_layer.point[0] + c_x) % floorplan.snap_grid
                        let n_d_y = (Math.abs((floorplan.warp_util.target_bounds.tl[1] % floorplan.snap_grid) - snap_layer.point[1]) + c_y) % floorplan.snap_grid
                        if((n_d_x/floorplan.snap_grid)<=0.5){
                            n_d_x = Math.abs(n_d_x)*-1
                        }else{
                            n_d_x = floorplan.snap_grid - n_d_x
                        }
                        if((n_d_y/floorplan.snap_grid)<=0.5){
                            n_d_y = Math.abs(n_d_y)*-1
                        }else{
                            n_d_y = floorplan.snap_grid - n_d_y
                        }
                        if(Math.abs(n_d_x) < Math.abs(d_x)){
                            d_x = n_d_x
                        }
                        if(Math.abs(n_d_y) < Math.abs(d_y)){
                            d_y = n_d_y
                        }
                    }
                }
                if((d_x + d_y) < Infinity){
                    if(move){
                        floorplan.move_feature(feature,d_x,d_y)
                    }
                }else{
                    d_x = 0
                    d_y = 0
                }
                return [d_x,d_y]
            }
            pseudo_move_feature(feature,nx,ny,move_corner=true){
                let floorplan = this
                let layer = floorplan.get_feature(feature)
                if(layer.layer.attributes.data.move){
                    $.each(layer.parent_layer.getLayers(),function(k,v){
                        let shapes = floorplan.get_shape_type(v)
                        if(shapes.t=="point"){
                            if($(shapes.s._icon).find(".floorplan_item_extra").length==0){
                                $(shapes.s._icon).find(".floorplan_item_icon").css({"transform":`translate(${nx}px,${ny}px)`})
                            }
                            $(shapes.s._icon).find(".floorplan_item_marker").css({"transform":`translate(${nx}px,${ny}px)`})
                        }else{
                            $(shapes.s._path).css({"transform":`translate(${nx}px,${ny}px)`})
                        }
                    })
                    floorplan.move_label({l:feature,point_address:true})
                    if(floorplan.corner_layer == feature && move_corner){
                        floorplan.pseudo_move_corners(nx,ny)
                    }
                }
            }
            rotate_feature(feature,angle){
                let floorplan = this
                let t = floorplan.get_shape_type(feature)
                if(t && t.t=="polygon"){
                    // angle is treated as a DELTA rotation (degrees)
                    let delta = (angle*1)
                    if(isNaN(delta) || !isFinite(delta) || Math.abs(delta) < 1e-12){
                        return
                    }

                    // accumulate rotation (keep consistent with Geoman + Item Details)
                    let cur = 0
                    if(feature && feature.attributes && feature.attributes.data && !isNaN(feature.attributes.data.rotation*1)){
                        cur = (feature.attributes.data.rotation*1)
                    }
                    let newRot = (cur + delta) % 360
                    if(newRot < 0){
                        newRot += 360
                    }

                    // Rotate around the CURRENT bounds center (prevents x/y drifting on rotation)
                    let pivot = null
                    try{
                        if(feature.getBounds && typeof feature.getBounds === "function"){
                            let c = feature.getBounds().getCenter()
                            pivot = [c.lng, c.lat]
                        }
                    }catch(_e){}
                    if(!pivot){
                        pivot = [
                            (t.bb[0][0] + t.bb[2][0]) / 2,
                            (t.bb[0][1] + t.bb[2][1]) / 2,
                        ]
                    }

                    let n_latlngs = []
                    let n_warp_util = new swf_geom({source:t.bb})
                    $.each(t.xys,function(k,v){
                        n_latlngs.push(
                            n_warp_util.rotate_shape({shape:v,angle:delta,pivot:pivot}).map(swf_geom.swap_vertices)
                        )
                    })
                    if(n_latlngs.length>0){
                        feature.setLatLngs(n_latlngs)
                        feature.attributes.data.rotation = newRot
                        floorplan.recalc_geometry(feature)
                        floorplan.move_label({l:feature,point_address:true})
                    }
                }
            }
            move_feature(feature,d_x,d_y,snap=false){
                let floorplan = this
                let layer = floorplan.get_feature(feature)
                let [snap_x,snap_y] = [d_x,d_y]
                if(layer.layer.attributes.data.move){
                    let new_geom = feature.attributes.data.geometry
                    $.each(layer.parent_layer.getLayers(),function(k,v){
                        let shapes = floorplan.get_shape_type(v)
                        switch(shapes.t){
                            case "point":
                                if($(shapes.s._icon).find(".floorplan_item_marker").length>0){
                                    $(v._icon).css({"transform":`unset`})
                                    $(shapes.s._icon).find(".floorplan_item_marker").css({"transform":`unset`})
                                    v.setLatLng({
                                        lat: v.getLatLng().lat + d_y,
                                        lng: v.getLatLng().lng + d_x
                                    })
                                }
                            break;
                            case "line":
                                $(v._path).css({"transform":`unset`})
                                v.setLatLngs(
                                    v.getLatLngs().map((latlng)=>{ 
                                        return {lat:latlng.lat+d_y,lng:latlng.lng+d_x} 
                                    })
                                )
                            break;
                            case "polygon":
                                $(v._path).css({"transform":`unset`})
                                v.setLatLngs(
                                    v.getLatLngs().map((ring)=>{ 
                                        return ring.map((latlng)=>{ 
                                            return {lat:latlng.lat+d_y,lng:latlng.lng+d_x} 
                                        })
                                    })
                                )
                            break;
                        }
                    })
                    if(snap){
                        let snap_xy = floorplan.snap_feature(layer.layer)
                        snap_x = snap_xy[0]
                        snap_y = snap_xy[1]
                        setTimeout(function(){
                            floorplan.move_label({l:feature,point_address:true})
                        },10)
                    }
                    floorplan.recalc_geometry(feature)
                    if(floorplan.corner_layer == feature){
                        floorplan.move_corners(feature)
                    }
                    floorplan.params.element.trigger("swf_floorplan:change_feature",[feature.attributes.data.layer,feature.attributes.data.id])
                }
                return [snap_x,snap_y]
            }
            paste_feature(params){
                let floorplan = this
                let default_params = {
                    layer:null,
                    data:{
                        d:{},
                        c:[0,0],
                        t:"polygon",
                    },
                    geometry:true,
                    style:true,
                }
                params = {...default_params,...params}
                if(params.data.hasOwnProperty("d")){
                    let d_xy = [params.layer.warp_util.target_bounds.c[0] - params.data.c[0],params.layer.warp_util.target_bounds.c[1] - params.data.c[1]]
                    let attr = params.layer.attributes.data
                    if(params.geometry){
                        attr.geometry = JSON.parse(JSON.stringify(params.data.d.geometry))
                        params.layer.attributes.data.geometry = params.data.d.geometry
                        let t = swf_map.get_shape_type(params.layer)
                        if(t.t == params.data.t){
                            switch(t.t){
                                case "point":
                                    params.layer.setLatLng(attr.geometry)
                                break;
                                case "line":
                                    params.layer.setLatLngs(attr.geometry)
                                break;
                                case "polygon":
                                    params.layer.setLatLngs(attr.geometry)
                                break;
                            }
                            floorplan.recalc_geometry(params.layer)
                        }
                        params.layer.attributes.data.rotation = params.data.d.rotation
                        swf_map.move_feature(params.layer,d_xy[0],d_xy[1])
                    }
                    if(params.style){
                        attr.feature_options = params.data.d.feature_options
                        params.layer.attributes.data.feature_options = params.data.d.feature_options
                        floorplan.style_feature(params.layer,attr.feature_options)
                    }
                    floorplan.set_font_size_layer(params.layer)
                    floorplan.move_label({l:params.layer,point_address:true})
                    floorplan.mode_disable()
                }
            }
            duplicate_feature(params){
                let floorplan = this
                let default_params = {
                    data:{
                        d:{},
                        c:[0,0],
                        t:"polygon",
                    },
                    name:null,
                    id:null,
                    layer_name:null,
                }
                params = {...default_params,...params}
                if(params.data.hasOwnProperty("d")){
                    if(params.name){
                        params.data.d.name = params.name
                    }
                    if(params.id){
                        params.data.d.id = params.id
                    }
                    if(params.layer_name){
                        params.data.d.layer = params.layer_name
                        delete params.data.d.feature_options
                        delete params.data.d.style_category
                    }
                    let feature_layer = floorplan.add_feature(params.data.d)

                    floorplan.move_feature(feature_layer.getLayers()[0],params.data.c[0],params.data.c[1])
                    floorplan.set_font_size_layer(feature_layer.getLayers()[0])
                    floorplan.move_label({l:feature_layer.getLayers()[0],point_address:true})
                }
            }
            enable_snap_to_grid(){
                let floorplan = this
                floorplan.snap_to_grid = true
                floorplan.update_snap_grid()
                floorplan.map.pm.setGlobalOptions({snapDistance:floorplan.metertopixel(floorplan.snap_grid)})
            }
            disable_snap_to_grid(){
                let floorplan = this
                floorplan.snap_to_grid = false
                floorplan.snap_grid = 0
                floorplan.map.pm.setGlobalOptions({snapDistance:floorplan.params.control_pm_options.snapDistance})
            }
            enable_snap_to_layer(){
                let floorplan = this
                floorplan.snap_to_layer = true
                floorplan.update_snap_layer()
            }
            disable_snap_to_layer(){
                let floorplan = this
                floorplan.snap_to_layer = false
                floorplan.snap_layers = []
            }
            metertopixel(s=0){
                let floorplan = this
                let result = 0
                let cm = {lat:floorplan.map.getCenter().lat,lng:floorplan.map.getCenter().lng}
                let cc = {...cm}
                cc.lat = cc.lat+s
                let pxm = floorplan.map.latLngToContainerPoint(cm)
                let pxc = floorplan.map.latLngToContainerPoint(cc)
                result = Math.abs(pxm.y - pxc.y)
                return result
            }
            set_snap(arr=null){
                let floorplan = this
                if(arr === null){
                    floorplan.disable_snap_to_grid()
                    floorplan.disable_snap_to_layer()
                }else{
                    if(typeof arr == "string" && arguments.length == 1){
                        arr = [arr]
                    }
                    if(arguments.length>0){
                        if(!(arr instanceof Array)){
                            arr = [...arguments]
                        }
                    }
                }
                $.each(arr,function(k,v){
                    switch(v){
                        case "grid":
                            floorplan.snap_to_grid = true
                        break;
                        case "layers":
                            floorplan.snap_to_layer = true
                        break;
                        default:
                            if(floorplan.layers.hasOwnProperty(v)){
                                floorplan.snap_to_layer = true
                            }
                        break;
                    }
                })
                if(floorplan.snap_to_layer){
                    floorplan.update_snap_layer()
                }
                if(floorplan.snap_to_grid){
                    floorplan.update_snap_grid()
                }
            }
            update_snap_layer(){
                let floorplan = this
                if(floorplan.snap_to_layer){
                    let n_snap_layers = []
                    $.each(floorplan.layers,function(k,v){
                        if(v.isVisible){
                            n_snap_layers.push(k)
                        }
                    })
                    floorplan.snap_layers = n_snap_layers
                }
            }
            update_snap_grid(){
                let floorplan = this
                let no_grid = true
                if(floorplan.snap_to_grid){
                    let min_snap = Infinity
                    $.each(floorplan.grids,function(k,v){
                        if(v.isVisible){
                            if(v.size < min_snap){
                                min_snap = v.size
                                no_grid = false
                            }
                        }
                    })
                    if(min_snap<Infinity){
                        floorplan.snap_grid = min_snap
                    }
                    if(no_grid){
                        floorplan.snap_grid = 0
                    }
                }
            }
            get_corner(l,pts=null){
                let floorplan = this
                if(pts===null){
                    pts = ["tl","tc","tr","mr","br","bc","bl","ml"]
                }
                let result = false
                let xys = []
                if(l.getBounds){
                    let bounds = l.getBounds()
                    let nw = l.getBounds().getNorthWest()
                    let se = l.getBounds().getSouthEast()
                    xys = [[nw.lng,nw.lat],[se.lng,se.lat]]
                    
                }else{
                    let bb = swf_geom.get_shape_bounds({shape:swf_geom.extrude_point([l.getLatLng().lng,l.getLatLng().lat],floorplan.tolerance)})
                    xys = [bb.tl,bb.br]
                }
                if(xys.length>0){
                    result = swf_geom.get_corner({
                        shape:xys,
                        fc:function(xy){return {lat:xy[1],lng:xy[0]}},
                        modes:pts,
                    })
                }
                return result
            }
            add_corners(params={}){
                let floorplan = this
                let default_params = {
                    l:null,
                    pts:null,
                    events:{
                        tl:{},
                        tc:{},
                        tr:{},
                        mr:{},
                        br:{},
                        bc:{},
                        bl:{},
                        ml:{},
                    },
                    rebuild:false,
                    style:null,
                }
                let style_object = {
                    box:`background-color: #fff;
                        border: 1px solid #3388ff;
                        border-radius: 0%;
                        margin: -8px 0 0 -8px !important;
                        width: 14px !important;
                        height: 14px !important;
                        outline: 0;
                        transition: opacity ease .3s;
                        transform: translate(50%,50%);`,
                    circle:`background-color: #fff;
                        border: 1px solid #3388ff;
                        border-radius: 14px;
                        margin: -8px 0 0 -8px !important;
                        width: 14px !important;
                        height: 14px !important;
                        outline: 0;
                        transition: opacity ease .3s;
                        transform: translate(50%,50%);`,
                    small_box:`background-color: #3388ff;
                        opacity:0.6;
                        border-radius: 0%;
                        margin: -6px 0 0 -6px !important;
                        width: 12px !important;
                        height: 12px !important;
                        outline: 0;
                        transition: opacity ease .3s;
                        transform: translate(50%,50%);`,
                }
                if(params.hasOwnProperty("events")){
                    params.events = {...default_params.events,...params.events}
                }
                params = {...default_params,...params}
                if(params.style === null){
                    params.style = style_object["box"]
                }else if(typeof params.style == "string"){
                    if(style_object.hasOwnProperty(params.style)){
                        params.style = style_object[params.style]
                    }
                }
                let l = params.l
                let pts = params.pts
                floorplan.corner_modes = pts
                if(floorplan.corners && !(params.rebuild) ){
                    floorplan.move_corners(l,params.style)
                }else{
                    if(params.rebuild){
                        floorplan.remove_corners()
                    }
                    floorplan.corner_geom = l.getLatLngs?params.l.getLatLngs():params.l.getLatLng();
                    let t = floorplan.get_shape_type(l)
                    let corners = null
                    if(t.t=="point"){
                        floorplan.corner_geom = [t.bb.map((xy)=>{return [xy[1],xy[0]]})]
                        floorplan.corner_warp_util = new swf_geom({
                            source:t.bb
                        })
                    }else{
                        floorplan.corner_warp_util = new swf_geom({
                            source:t.bb
                        })
                    }
                    floorplan.corners = {}
                    floorplan.corner_layer = l
                    corners = floorplan.get_corner(l,pts)
                    $.each(corners,function(k,v){
                        let corner = new L.Marker(v, {
                            draggable: false,
                            icon: L.divIcon({ 
                                className: 'marker-icon-square-container',
                                html:`<div style="${params.style}">
                                </div>`
                            }),
                        })
                        corner.attributes = {
                            data:{
                                events:params.events[k],
                                type:k,
                            }
                        }
                        $.each(params.events[k],function(ky,vl){
                            corner.on(ky,function(e){
                                vl(floorplan,e)
                            })
                        })
                        corner.addTo(floorplan.map)
                        floorplan.corners[k] = corner
                    })
                }
            }
            pseudo_move_corners(x,y){
                let floorplan = this
                if(floorplan.corners){
                    $.each(floorplan.corners,function(k,v){
                        if(v._icon){
                            $(v._icon).children().eq(0).css({"transform":`translate(calc(50% + ${x}px), calc(50% + ${y}px))`})
                        }
                    })
                }
            }
            move_corners(l,style=null){
                let floorplan = this
                if(l.attributes.data.move){
                    floorplan.corner_layer = l
                    let corners = floorplan.get_corner(l,floorplan.corner_modes)
                    $.each(corners,function(k,v){
                        if(floorplan.corners.hasOwnProperty(k)){
                            $(floorplan.corners[k]._icon).children().eq(0).css({"transform":"translate(50%,50%)"})
                            floorplan.corners[k].setLatLng(v)
                            floorplan.corners[k].addTo(floorplan.map)
                        }
                    })
                    floorplan.corner_geom = l.getLatLngs?l.getLatLngs():l.getLatLng();
                    let t = swf_map.get_shape_type(l)
                    if(t.t == "point"){
                        floorplan.corner_geom = [t.bb.map((xy)=>{return [xy[1],xy[0]]})]
                        floorplan.corner_warp_util = new swf_geom({
                            source:t.bb
                        })
                    }else{
                        floorplan.corner_warp_util = new swf_geom({
                            source:t.bb
                        })
                    }
                }
            }
            remove_corners(keep=true){
                let floorplan = this
                if(floorplan.corners){
                    if(floorplan.corners){
                        $.each(floorplan.corners,function(k,v){
                            floorplan.map.removeLayer(v)
                        })
                    }
                }
                if(!keep){
                    floorplan.corners = null
                }
            }
            evenpolygon(params){
                let floorplan = this
                let default_params = {
                    l:null,
                    radius:null,
                    n:6,
                    start_angle:0,
                    end_angle:360,
                }
                params = {...default_params,...params}
                params.start_angle = params.start_angle % 360
                params.end_angle = params.end_angle % 360
                let l = params.l
                let r = params.radius
                let n = params.n
                let center = null
                let radius = null
                let degree = 0
                let result = null
                if(l.getLatLngs){
                    if(l.getLatLngs()[0].hasOwnProperty('lat')){
                        center = swf_geom.calc_centroid( l.getLatLngs().map((xy)=>{return ([xy.lng,xy.lat])}) )
                    }else{
                        center = swf_geom.calc_centroid( l.getLatLngs()[0].map((xy)=>{return ([xy.lng,xy.lat])}) )
                    }
                }else if(l.getLatlng){
                    center = [l.getLatLng().lng,l.getLatLng().lat]
                }else if((l.hasOwnProperty('lat')) && (l.hasOwnProperty('lng'))){
                    center = [l.lng,l.lat]
                }else{
                    center = l
                }
                if(typeof r == "number"){
                    radius = r
                }else if(r.getLatLngs){
                    if(l.getLatLngs()[0].hasOwnProperty('lat')){
                        radius = swf_geom.calc_centroid( r.getLatLngs().map((xy)=>{return ([xy.lng,xy.lat])}) )
                    }else{
                        radius = swf_geom.calc_centroid( r.getLatLngs()[0].map((xy)=>{return ([xy.lng,xy.lat])}) )
                    }
                    radius = swf_geom.calc_distance([center,radius])
                }else if(r.getLatlng){
                    radius = r.getLatLng().map((xy)=>{return ([xy.lng,xy.lat])})
                    radius = swf_geom.calc_distance([center,radius])
                }else if((r.hasOwnProperty('lat')) && (r.hasOwnProperty('lng'))){
                    radius = [r.lng,r.lat]
                }else{
                    radius = r
                }
                if(radius instanceof Array){
                    degree = swf_geom.calc_bearing([center,radius])
                    radius = swf_geom.calc_distance([center,radius])
                }
                if(params.start_angle){
                    degree = params.start_angle
                }
                if(center && radius){
                    let max_angle = 360
                    if(params.end_angle != params.start_angle){
                        max_angle = params.end_angle - params.start_angle
                        if(max_angle<0){
                            max_angle = (360 + params.end_angle) - params.start_angle
                        }
                        max_angle = max_angle % 360
                    }
                    for(var i=0;i<n;i++){
                        if(result === null){
                            result = []
                        }
                        let angle = (((i/n) * max_angle) + degree) % 360
                        result.push(swf_geom.point_on_circle(center,radius, angle ))
                    }
                    if(params.end_angle != params.start_angle){
                        result.push(swf_geom.point_on_circle(center,radius, params.end_angle % 360 ))
                        result.push(center)
                    }
                }
                return result
            }
            default_corner_events_mousedown(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                if(floorplan.active_corner_target === null){
                }
                floorplan.active_corner_initial_lat = Number(e.latlng.lat)
                floorplan.active_corner_initial_lng = Number(e.latlng.lng)
                floorplan.active_corner_initial_x = e.originalEvent.screenX
                floorplan.active_corner_initial_y = e.originalEvent.screenY
                floorplan.active_corner_lat = Number(e.latlng.lat)
                floorplan.active_corner_lng = Number(e.latlng.lng)
                floorplan.active_corner_target = e.target
                floorplan.active_corner_type = e.target.attributes.data.type
            }
            resize_feature_by_corner(d_lng,d_lat){
                let floorplan = this
                let ok_x = false
                let ok_y = false
                switch(floorplan.active_corner_type){
                    case "tl":
                    case "tr":
                    case "br":
                    case "bl":
                        ok_x = true
                        ok_y = true
                    break;
                    case "tc":
                    case "bc":
                        ok_y = true
                    break;
                    case "mr":
                    case "ml":
                        ok_x = true
                    break;
                }
                floorplan.active_corner_target.setLatLng({
                    lat:ok_y?d_lat:floorplan.active_corner_target.getLatLng().lat,
                    lng:ok_x?d_lng:floorplan.active_corner_target.getLatLng().lng,
                })
                floorplan.scale_xy()
                let n_affine = floorplan.corner_warp_util.calc_affine("source",[
                    [floorplan.corners['tl'].getLatLng().lng,floorplan.corners['tl'].getLatLng().lat],
                    [floorplan.corners['tr'].getLatLng().lng,floorplan.corners['tr'].getLatLng().lat],
                    [floorplan.corners['br'].getLatLng().lng,floorplan.corners['br'].getLatLng().lat],
                    [floorplan.corners['bl'].getLatLng().lng,floorplan.corners['bl'].getLatLng().lat],
                ])
                if(floorplan.corner_layer.attributes.data.shape_type == "polygon"){
                    let n_latlngs = []
                    $.each(floorplan.corner_geom,function(k,v){
                        let tmp = []
                        $.each(v,function(ky,vl){
                            let n_xy = floorplan.corner_warp_util.apply_affine({xy:[vl.lng,vl.lat],matrix:n_affine})
                            tmp.push(L.latLng(
                                n_xy[1],n_xy[0]
                            ))
                        })
                        n_latlngs.push(tmp)
                    })
                    floorplan.corner_layer.setLatLngs(n_latlngs);
                }else if(floorplan.corner_layer.attributes.data.shape_type == "line"){
                    let n_latlngs = []
                    $.each(floorplan.corner_geom,function(k,v){
                        let n_xy = floorplan.corner_warp_util.apply_affine({xy:[v.lng,v.lat],matrix:n_affine})
                        n_latlngs.push(L.latLng(
                            n_xy[1],n_xy[0]
                        ))
                    })
                    floorplan.corner_layer.setLatLngs(n_latlngs);
                }else{
                    if(floorplan.corner_layer.getLatLng){
                        let n_latlng = scale_geom.apply_affine({xy:[floorplan.corner_geom.lng,floorplan.corner_geom.lat],affine:n_affine})
                        floorplan.corner_layer.setLatLng(L.latLng(n_latlng[1],n_latlng[0]));
                    }
                }
                floorplan.move_label({l:floorplan.corner_layer,point_address:true})
                floorplan.recalc_geometry(floorplan.corner_layer)
            }
            default_corner_events_mousemove(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                if(floorplan.active_corner_target){
                    switch(floorplan.active_mode){
                        case "resize":
                            floorplan.resize_feature_by_corner(e.latlng.lng,e.latlng.lat)
                        break;
                        case "move":
                            let nx = e.originalEvent.screenX - floorplan.active_corner_initial_x
                            let ny = e.originalEvent.screenY - floorplan.active_corner_initial_y
                            floorplan.active_corner_lat = e.latlng.lat
                            floorplan.active_corner_lng = e.latlng.lng
                            floorplan.active_corner_d_lat = floorplan.active_corner_lat - floorplan.active_corner_initial_lat
                            floorplan.active_corner_d_lng = floorplan.active_corner_lng - floorplan.active_corner_initial_lng
                            if(floorplan.corner_layer){
                                $.each(floorplan.corners,function(k,v){
                                    if(v._icon){
                                        $(v._icon).children().eq(0).css({"transform":`translate(calc(50% + ${nx}px), calc(50% + ${ny}px))`})
                                    }
                                })
                                let x = L.PM.Utils.pxRadiusToMeterRadius(Math.abs(nx),floorplan.map,[0,0]) * (Math.abs(nx)/nx)
                                let y = L.PM.Utils.pxRadiusToMeterRadius(Math.abs(ny),floorplan.map,[0,0]) * ((Math.abs(ny)/ny)*-1)
                                floorplan.corner_layer.d_lat = y
                                floorplan.corner_layer.d_lng = x
                                floorplan.pseudo_move_feature(floorplan.corner_layer,nx,ny,false)
                            }
                        break;
                    }
                }
            }
            default_corner_events_mouseup(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                if(floorplan.active_mode == "move"){
                    floorplan.move_feature(floorplan.corner_layer,floorplan.corner_layer.d_lng,floorplan.corner_layer.d_lat)
                }
                if(floorplan.active_mode == "resize"){
                    let snap_xy = floorplan.snap_feature(floorplan.active_corner_target,false)
                    switch(floorplan.active_corner_type){
                        case "tc":
                        case "bc":
                            snap_xy[0] = 0
                        break;
                        case "mr":
                        case "ml":
                            snap_xy[1] = 0
                        break;
                    }
                    floorplan.active_corner_target.setLatLng({
                        lat:floorplan.active_corner_target.getLatLng().lat + snap_xy[1],
                        lng:floorplan.active_corner_target.getLatLng().lng + snap_xy[0],
                    })
                    floorplan.resize_feature_by_corner(floorplan.active_corner_target.getLatLng().lng,floorplan.active_corner_target.getLatLng().lat)
                    floorplan.params.element.trigger("swf_floorplan:change_feature",[floorplan.corner_layer.attributes.data.layer,floorplan.corner_layer.attributes.data.id])
                    floorplan.params.element.trigger("swf_floorplan:idle")
                    floorplan.update_minimap()
                }
                if(floorplan.active_target){
                    floorplan.set_font_size_layer(floorplan.active_target)
                }
                floorplan.active_corner_target = null
                floorplan.active_corner_type = null
            }
            default_corner_events_mouseover(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                floorplan.map.dragging.disable()
            }
            default_corner_events_mouseout(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                floorplan.map.dragging.enable()
            }
            default_map_events_dblclick(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                if(floorplan.active_target){
                    let layer = floorplan.get_feature(floorplan.active_target)
                    if(layer.measurement){
                        floorplan.map.removeLayer(layer.measurement)
                    }
                }
                floorplan.unhighlight_feature()
                floorplan.mode_disable()
                floorplan.is_down = false
                floorplan.is_moving = false
            }
            default_map_events_mouseup(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                if(["move","resize","rotate","edit"].includes(floorplan.active_mode) && !(floorplan.active_target)){
                    let pointer_bounds = swf_geom.get_shape_bounds({shape:swf_geom.extrude_point([floorplan.mouseLng,floorplan.mouseLat],floorplan.tolerance)})
                    let llbounds = new L.latLngBounds([
                        {lat:pointer_bounds.tl[1],lng:pointer_bounds.tl[0]},
                        {lat:pointer_bounds.br[1],lng:pointer_bounds.br[0]},
                    ])
                    let target = floorplan.search_in_bounds(llbounds)
                    if(target){
                        if(Object.keys(target).length>0){
                            target = target[Object.keys(target)[0]]
                            e.target = target
                            if(target.attributes.data.events.mousedown){
                                target.attributes.data.events.mousedown(floorplan,e)
                            }else{
                                floorplan.default_item_events_mousedown(floorplan,e)
                            }
                            setTimeout(function(){
                                if(target.attributes.data.events.mouseup){
                                    target.attributes.data.events.mouseup(floorplan,e)
                                }else{
                                    floorplan.default_item_events_mouseup(floorplan,e)
                                }
                            },10)
                        }
                    }
                }else{
                    if(floorplan.active_corner_target){
                        floorplan.active_corner_target.attributes.data.events.mouseup(floorplan,e)
                    }
                    if(floorplan.active_target && floorplan.is_move_and_out){
                        let new_e = {latlng:e.latlng,originalEvent:e,target:e.active_target}
                        if(floorplan.active_target.attributes.data.events.mouseup){
                            floorplan.active_target.attributes.data.events.mouseup(floorplan,new_e)
                        }else if(floorplan.default_item_events_mouseup){
                            floorplan.default_item_events_mouseup(floorplan,new_e)
                        }
                    }
                    if(floorplan.active_mode == "duplicate"){
                        let new_data = {...floorplan.copy_clipboard}
                        new_data.c = [floorplan.mouseLng - floorplan.copy_clipboard.c[0],floorplan.mouseLat - floorplan.copy_clipboard.c[1]]
                        floorplan.duplicate_feature({
                            data:new_data,
                            name:"DUPLICATE "+new_data.d.name,
                            id:"duplicate_"+new_data.d.id,
                        })
                        floorplan.mode_disable()
                    }
                }
            }
            default_map_events_keydown(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                if(floorplan.focus && floorplan.edit){
                    switch(e.originalEvent.code){
                        case floorplan.params.shortcut_key.show_measurements:
                            if(floorplan.show_measurements){
                                floorplan.show_measurements()
                            }
                        break;
                        case floorplan.params.shortcut_key.group_selection:
                            floorplan.group_selection_mode = true
                            if(floorplan.params.with_indicator){
                                floorplan.add_panel({
                                    id:"group",
                                    text:`<div style="${floorplan.params.indicator_style}">Select Item to group</div>`,
                                    duration:0,
                                })
                            }
                        break;
                        case floorplan.params.shortcut_key.duplicate:
                            floorplan.mode_duplicate()
                        break;
                    }
                }
            }
            default_map_events_keyup(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                if(floorplan.focus && floorplan.edit){
                    switch(e.originalEvent.code){
                        case floorplan.params.shortcut_key.quit:
                            floorplan.mode_disable()
                        break;
                        case floorplan.params.shortcut_key.copy:
                            floorplan.mode_copy()
                        break;
                        case floorplan.params.shortcut_key.paste:
                            floorplan.mode_paste()
                        break;
                        case floorplan.params.shortcut_key.show_measurements:
                            floorplan.hide_measurements()
                        break;
                        case floorplan.params.shortcut_key.duplicate:
                            floorplan.mode_disable()
                        break;
                        case floorplan.params.shortcut_key.group_selection:
                            floorplan.group_selection_mode = false
                            floorplan.remove_panel("group")
                        break;
                        case floorplan.params.shortcut_key.edit_vertex:
                            floorplan.mode_edit()
                        break;
                        case floorplan.params.shortcut_key.move:
                            floorplan.mode_move()
                        break;
                        case floorplan.params.shortcut_key.resize:
                            floorplan.mode_resize()
                        break;
                        case floorplan.params.shortcut_key.rotate:
                            floorplan.mode_rotate()
                        break;
                        case floorplan.params.shortcut_key.quick_draw:
                            if(typeof floorplan.params.quick_draw == "function"){
                                floorplan.params.quick_draw()
                            }
                        break;
                    }
                }
            }
            default_map_events_mousemove(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                if(e.originalEvent.target){
                    if($(e.originalEvent.target).hasClass("swf_floorplan")){
                        floorplan.focus = true
                    }else{
                        floorplan.focus = false
                        let query = ['.leaflet-tile-pane','.leaflet-overlay-pane','.leaflet-shadow-pane','.leaflet-marker-pane','.leaflet-swf_pane_always_bottom-pane','.leaflet-swf_pane_always_top-pane','.leaflet-swf_pane_draw-pane']
                        $.each(floorplan.layers,function(k,v){
                            query.push(`.leaflet-${v.attributes.data.name}-pane`)
                        })
                        if($(e.originalEvent.target).parents(query.join(",")).length>0 && $(".swf_floorplan input:focus,.swf_floorplan select:focus,.swf_floorplan textarea:focus").length==0){
                            floorplan.focus = true
                        }
                    }
                }
                floorplan.mouseLat = e.latlng.lat
                floorplan.mouseLng = e.latlng.lng
                floorplan.mouseX = e.originalEvent.screenX
                floorplan.mouseY = e.originalEvent.screenY
                if(floorplan.is_moving && floorplan.move_target && floorplan.is_move_and_out){
                    let new_e = {
                        latlng:{
                            lat:e.latlng.lat,
                            lng:e.latlng.lng,
                        },
                        originalEvent:{
                            screenX:e.originalEvent.screenX,
                            screenY:e.originalEvent.screenY,
                        },
                    }
                    if(typeof floorplan.move_target.attributes.data.events.mousemove == "function"){
                        floorplan.move_target.attributes.data.events.mousemove(floorplan,new_e)
                    }
                    if(typeof floorplan.default_item_events_mousemove == "function"){
                        floorplan.default_item_events_mousemove(floorplan,new_e)
                    }
                }
                if(floorplan.active_corner_target){
                    floorplan.active_corner_target.attributes.data.events.mousemove(floorplan,e)
                }
                if(floorplan.draw_target){
                    let tmp_xys = []
                    let mouse_pt = L.latLng(floorplan.mouseLat,floorplan.mouseLng)
                    floorplan.map.eachLayer(function(f){
                        if(f._pmTempLayer){
                            if($(f._icon).hasClass("marker-icon cursor-marker")){
                                mouse_pt = f.getLatLng()
                            }
                        }
                    })
                    let ok_measure = true;
                    switch(floorplan.draw_type){
                        case "Polygon":
                            if(floorplan.draw_target.getLatLngs){
                                if(floorplan.draw_target.getLatLngs().length>0){
                                    tmp_xys = [...floorplan.draw_target.getLatLngs()]
                                    let d = floorplan.calc_distance_px({lat:floorplan.mouseLat,lng:floorplan.mouseLng},tmp_xys[0])
                                    floorplan.add_guide_line()
                                    if(d>=floorplan.snapDistance){
                                        tmp_xys.push(mouse_pt)
                                    }
                                }
                            }
                        break;
                        case "Line":
                            if(floorplan.draw_target.getLatLngs){
                                if(floorplan.draw_target.getLatLngs().length>0){
                                    tmp_xys = [...floorplan.draw_target.getLatLngs(),mouse_pt]
                                    floorplan.add_guide_line()
                                }
                            }
                        break;
                        case "Rectangle":
                            if(floorplan.draw_target._latlngs){
                                tmp_xys = [...floorplan.draw_target._latlngs[0]]
                                tmp_xys.splice(3,1)
                                floorplan.add_guide_line()
                            }
                        break;
                        case "Circle":
                            if(floorplan.draw_target._latlng){
                                tmp_xys = [floorplan.draw_target._latlng,mouse_pt]
                                floorplan.add_guide_line()
                            }
                            if(floorplan.draw_target._mRadius==0){
                                ok_measure = false
                            }else{
                                if(tmp_xys){
                                    let n_latlngs = null
                                    if(floorplan.clip_circle){
                                        n_latlngs = floorplan.evenpolygon({
                                            l:[tmp_xys[0].lng,tmp_xys[0].lat],
                                            radius:[tmp_xys[1].lng,tmp_xys[1].lat],
                                            n:128,
                                            start_angle:floorplan.clip_circle_start,
                                            end_angle:floorplan.clip_circle_end,
                                        })
                                    }else{
                                        if((floorplan.evenpolygon_n*1>2)){
                                            n_latlngs = floorplan.evenpolygon({
                                                l:[tmp_xys[0].lng,tmp_xys[0].lat],
                                                radius:[tmp_xys[1].lng,tmp_xys[1].lat],
                                                n:floorplan.evenpolygon_n,
                                            })
                                        }
                                    }
                                    if(n_latlngs){
                                        n_latlngs = [n_latlngs.map((xy)=>{ return {lat:xy[1],lng:xy[0]} })]
                                        tmp_xys.push(n_latlngs[0][1])
                                        let ok_create = true
                                        if(floorplan.evenpolygon_target){
                                            if(floorplan.evenpolygon_target.setLatLngs){
                                                floorplan.evenpolygon_target.setLatLngs(n_latlngs)
                                                ok_create = false
                                            }
                                        }
                                        if(ok_create){
                                            floorplan.evenpolygon_target = new L.Polygon(n_latlngs,floorplan.params.default_poly_options)
                                            floorplan.evenpolygon_target.addTo(floorplan.map)
                                        }
                                    }
                                }
                            }
                        break;
                    }
                    if(ok_measure){
                        if(!(floorplan.draw_measurement) && tmp_xys.length >= 2 ){
                            floorplan.draw_measurement = floorplan.prep_measurements(tmp_xys)
                            floorplan.map.addLayer(floorplan.draw_measurement)
                        }else{
                            let new_measurements = floorplan.update_measurements(tmp_xys,floorplan.draw_measurement)
                            if(new_measurements.hasOwnProperty("attributes")){
                                if(new_measurements.attributes.isMeasurement){
                                    floorplan.map.removeLayer(floorplan.draw_measurement)
                                    floorplan.draw_measurement = new_measurements
                                    floorplan.map.addLayer(floorplan.draw_measurement)
                                }
                            }
                        }
                    }
                }
            }
            "default_map_events_pm:drawstart"(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                let new_shape = e.workingLayer
                floorplan.draw_target = new_shape
                floorplan.draw_type = e.shape
                if(floorplan.active_mode == "draw"){
                    floorplan.populate_xy()
                    floorplan.params.element.trigger("swf_floorplan:draw")
                }
            }
            "default_map_events_pm:drawend"(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                floorplan.draw_target = null
                floorplan.draw_type = null
                floorplan.evenpolygon_target = null
                floorplan.evenpolygon_n = 0
                if(floorplan.draw_measurement){
                    floorplan.map.removeLayer(floorplan.draw_measurement)
                }
                floorplan.draw_measurement = null
            }
            "default_map_events_pm:create"(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                let shape_type = "polygon"
                let new_shape = e.layer
                let geometry = null
                let label_position = "middle center"
                let new_shape_params = {}
                switch(e.shape){
                    case "Rectangle":
                        shape_type = "polygon"
                        let bounds = new_shape.getBounds();
                        let corners = [
                            bounds.getSouthWest(),
                            bounds.getNorthWest(),
                            bounds.getNorthEast(),
                            bounds.getSouthEast(),
                            bounds.getSouthWest()
                        ];
                        geometry = [corners.map((xy)=>{ return ([xy.lat,xy.lng]) })]
                    break;
                    case "Line":
                        shape_type = "line"
                        geometry = new_shape.getLatLngs().map((xy)=>{ return ([xy.lat,xy.lng]) })
                    break;
                    case "Marker":
                        shape_type = "point"
                        geometry = [new_shape.getLatLng().lat,new_shape.getLatLng().lng]
                        label_position = "bottom center"
                    break;
                    case "Circle":
                        if(floorplan.evenpolygon_target){
                            shape_type = "evenpolygon"
                            if((floorplan.clip_circle_start % 360) != (floorplan.clip_circle_end % 360)){
                                shape_type = "clipcircle"
                                new_shape_params.start_angle = floorplan.clip_circle_start*1
                                new_shape_params.end_angle = floorplan.clip_circle_end*1
                            }
                            geometry = [floorplan.evenpolygon_target.getLatLngs()[0].map((xy)=>{ return ([xy.lat,xy.lng]) })]
                            floorplan.map.removeLayer(floorplan.evenpolygon_target)
                        }else{
                            shape_type = "polycircle"
                            geometry = [floorplan.evenpolygon({
                                l:[e.layer._latlng.lng,e.layer._latlng.lat],
                                radius:e.layer._mRadius,
                                n:128,
                            }).map((xy)=>{return [xy[1],xy[0]]})]
                        }
                    break;
                    default:
                        geometry = [new_shape.getLatLngs()[0].map((xy)=>{ return ([xy.lat,xy.lng]) })]
                    break;
                }
                let extra_info = "#"+(floorplan.layers[floorplan.active_layer].getLayers().length+1)
                if(floorplan.active_mode == "measure"){
                    extra_info = ""
                }
                floorplan.map.removeLayer(e.layer)
                let item_id = swf_floorplan.generate_uuid("xyx7yxy")
                let item_name = `#${(floorplan.active_layer?floorplan.active_layer:"draw")}-${item_id}`
                if(floorplan.layers[floorplan.active_layer]){
                    if(floorplan.layers[floorplan.active_layer].attributes.data.alias){
                        item_name = `#${floorplan.layers[floorplan.active_layer].attributes.data.alias} ${(floorplan.layers[floorplan.active_layer].getLayers().length+1)}`
                    }
                }
                new_shape_params = {
                    ...new_shape_params,
                    rotation:0,
                    layer:(floorplan.active_layer?floorplan.active_layer:"draw"),
                    name:item_name,
                    id:`${(floorplan.active_layer?floorplan.active_layer:"draw")}_${item_id}`,
                    events:{},
                    shape_type:shape_type,
                    transform:false,
                    legacy:false,
                    geometry:geometry,
                }
                if(floorplan.active_mode == "measure"){
                    new_shape_params.extra=[
                        {
                            content:extra_info,
                        }
                    ]
                    new_shape_params.label = false
                }
                if(floorplan.active_mode == "pathfinder"){
                    floorplan.add_panel({
                        id:"pathfinder",
                        text:`<div style="${floorplan.params.indicator_style}">Calculating paths ...</div>`,
                        duration:0,
                    })
                }
                if(floorplan.active_mode == "merge_feature"){
                    floorplan.add_panel({
                        id:"merge_feature",
                        text:`<div style="${floorplan.params.indicator_style}">Merging ...</div>`,
                        duration:0,
                    })
                }
                let group = floorplan.add_feature(new_shape_params)
                setTimeout(function(){
                    floorplan.set_font_size({layer:floorplan.layers[floorplan.active_layer]})
                    switch(floorplan.active_mode){
                        case "move_grid":
                            floorplan.move_grid_target = group.getLayers()[0]
                            floorplan.move_grid()
                        break;
                        case "draw":
                            floorplan.params.element.trigger("swf_floorplan:draw_end")
                            floorplan.mode_disable()
                            if(floorplan.continuous){
                                floorplan.draw(floorplan.continuous)
                            }
                        break;
                        case "pathfinder":
                            var paths = [...floorplan.get_shape_type(floorplan.get_feature("swf_path_marker",Object.keys(floorplan.layers["swf_path_marker"].ids)[0]).layer).xys]
                            floorplan.empty_layer("swf_path_marker")
                            floorplan.find_path({
                                paths:paths,
                                buffer:floorplan.path_size,
                            })
                        break;
                        case "merge_feature":
                            var paths = [...floorplan.get_shape_type(floorplan.get_feature("swf_path_marker",Object.keys(floorplan.layers["swf_path_marker"].ids)[0]).layer).xys]
                            floorplan.empty_layer("swf_path_marker")
                            floorplan.merge_feature({
                                paths:paths,
                            })
                        break;
                        default:
                            floorplan.mode_disable(floorplan.active_layer)
                        break;
                    }
                },200)
            }
            default_item_events_dblclick(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                if(floorplan.params.cycle_mode){
                    floorplan.set_mode(String(floorplan.next_mode))
                    if(floorplan.default_item_events_mousedown){
                        floorplan.default_item_events_mousedown(e)
                    }
                    setTimeout(function(){
                        if(floorplan.default_item_events_mouseup){
                            floorplan.default_item_events_mouseup(e)
                        }
                    },100)
                }
            }
            group_selection_mode_mousedown(floorplan,e){
            }
            group_selection_mode_mouseup(floorplan,e){
                let target_info = null
                try{
                    target_info = {...e.target.attributes.data}
                    target_info.original_layer = target_info.layer
                    target_info.original_id = target_info.id
                    target_info.id = target_info.layer+"_"+target_info.id
                    target_info.layer = "group_selection"
                }catch(error){}
                if(target_info){
                    if(!(floorplan.layers.group_selection.ids.hasOwnProperty(target_info.id))){
                        let l = floorplan.add_feature(target_info)
                        floorplan.set_font_size_layer(l.getLayers()[0])
                        floorplan.hide_feature(floorplan.get_feature(target_info.original_layer,target_info.original_id).layer)
                    }else{
                        let l_id = floorplan.layers.group_selection.ids[target_info.id]
                        if(floorplan.layers.group_selection.getLayer(l_id)){
                            floorplan.show_feature(floorplan.get_feature(target_info.original_layer,target_info.original_id).layer)
                            floorplan.remove_feature(floorplan.layers.group_selection.getLayer(l_id))
                        }
                    }
                    floorplan.group_selection_update_container()
                }
            }
            group_selection_update_container(){
                let floorplan = this
                let group_selection_container = floorplan.get_feature("group_selection_container","group_container")
                if(floorplan.layers.group_selection.getLayers().length>0){
                    floorplan.group_selection_bounds = new L.latLngBounds()
                    floorplan.layers.group_selection.eachLayer(function(v,k){
                        v.getLayers()[0].bringToFront()
                        if(v.getLayers()[0].getBounds){
                            floorplan.group_selection_bounds.extend(v.getLayers()[0].getBounds())
                        }else if(v.getLayers()[0].getLatLng){
                            floorplan.group_selection_bounds.extend(v.getLayers()[0].getLatLng())
                        }
                    })
                    let new_bounds = [
                        floorplan.group_selection_bounds.getNorthWest(),
                        floorplan.group_selection_bounds.getNorthEast(),
                        floorplan.group_selection_bounds.getSouthEast(),
                        floorplan.group_selection_bounds.getSouthWest(),
                    ]
                    if(group_selection_container){
                        group_selection_container.layer.setLatLngs(new_bounds)
                    }else{
                        floorplan.add_feature({
                            id:"group_container",
                            layer:"group_selection_container",
                            name:"",
                            shape_type:"polygon",
                            geometry:[new_bounds.map((xy)=>{ return ([xy.lat,xy.lng]) })],
                            transform:false,
                            feature_options:{
                                ...floorplan.params.default_group_selection_feature_options
                            },
                        })
                    }
                    floorplan.get_feature("group_selection_container","group_container").layer.bringToFront()
                    floorplan.params.element.trigger("swf_floorplan:group_create")
                }else{
                    if(group_selection_container){
                        floorplan.remove_feature(group_selection_container.layer)
                        floorplan.params.element.trigger("swf_floorplan:group_destroy")
                    }
                }
                floorplan.params.element.trigger("swf_floorplan:group_selection")
            }
            group_selection_move(d_x,d_y){
                let floorplan = this
                floorplan.layers.group_selection.eachLayer((layer)=>{
                    layer.getLayers()[0].d_lat = swf_map.get_feature("group_selection_container","group_container").layer.d_lat
                    layer.getLayers()[0].d_lng = swf_map.get_feature("group_selection_container","group_container").layer.d_lng
                    floorplan.move_feature(layer.getLayers()[0],d_x,d_y)
                })
            }
            group_selection_apply_changes(){
                let floorplan = this
                floorplan.layers.group_selection.eachLayer((layer)=>{
                    let l = layer.getLayers()[0]
                    let ol = floorplan.get_feature(l.attributes.data.original_layer,l.attributes.data.original_id).layer
                    let t = floorplan.get_shape_type(l)
                    let ot = floorplan.get_shape_type(ol)
                    let [d_x,d_y] = [null,null]
                    switch(t.t){
                        case "point":
                            d_x = t.xys[0] - ot.xys[0]
                            d_y = t.xys[1] - ot.xys[1]
                        break;
                        case "line":
                            d_x = t.xys[0][0] - ot.xys[0][0]
                            d_y = t.xys[0][1] - ot.xys[0][1]
                        break;
                        case "polygon":
                            d_x = t.xys[0][0][0] - ot.xys[0][0][0]
                            d_y = t.xys[0][0][1] - ot.xys[0][0][1]
                        break;
                    }
                    if((d_x) && (d_y)){
                        ol.attributes.data.legacy = false
                        ol.attributes.data.transform = false
                        floorplan.move_feature(ol,d_x,d_y)
                        setTimeout(function(){
                            floorplan.move_label({l:ol,point_address:true})
                        },10)
                    }
                })
                floorplan.mode_disable()
            }
            group_selection_arrange(mode){
                let floorplan = this
                let ok_go = false
                let nx = 0
                let ny = 0
                $.each(floorplan.layers.group_selection.getLayers(),function(index,layer){
                    let l = layer.getLayers()[0]
                    let t = floorplan.get_shape_type(l)
                    let new_geom = t.bb
                    let bb = swf_geom.get_shape_bounds({shape:new_geom})
                    if(index==0){
                        switch(mode){
                            case "top":
                                nx = bb.tc[0]
                                ny = bb.tc[1]
                            break;
                            case "right":
                                nx = bb.mr[0]
                                ny = bb.mr[1]
                            break;
                            case "bottom":
                                nx = bb.bc[0]
                                ny = bb.bc[1]
                            break;
                            case "left":
                                nx = bb.ml[0]
                                ny = bb.ml[1]
                            break;
                        }
                    }else{
                        switch(mode){
                            case "top":
                                nx = (nx - bb.bc[0])
                                ny = (ny - bb.bc[1])
                            break;
                            case "right":
                                nx = (nx - bb.ml[0])
                                ny = (ny - bb.ml[1])
                            break;
                            case "bottom":
                                ny = (ny - bb.tl[1])
                                nx = (nx - bb.tc[0])
                            break;
                            case "left":
                                nx = (nx - bb.tr[0])
                                ny = (ny - bb.ml[1])
                            break;
                        }
                        floorplan.move_feature(l,nx,ny)
                        floorplan.move_label({l:l,point_address:true})
                        bb = swf_geom.get_shape_bounds({shape:l.warp_util.target})
                        switch(mode){
                            case "top":
                                nx = bb.tc[0]
                                ny = bb.tc[1]
                            break;
                            case "right":
                                nx = bb.mr[0]
                                ny = bb.mr[1]
                            break;
                            case "bottom":
                                nx = bb.bc[0]
                                ny = bb.bc[1]
                            break;
                            case "left":
                                nx = bb.ml[0]
                                ny = bb.ml[1]
                            break;
                        }
                    }
                })
                floorplan.group_selection_update_container()
            }
            group_selection_align(alignment){
                let floorplan = this
                let ok_go = false
                let nx = 0
                let ny = 0
                $.each(floorplan.layers.group_selection.getLayers(),function(index,layer){
                    let l = layer.getLayers()[0]
                    let t = floorplan.get_shape_type(l)
                    let new_geom = t.bb
                    let bb = swf_geom.get_shape_bounds({shape:new_geom})
                    if(index==0){
                        switch(alignment){
                            case "left":
                                nx = bb.tl[0]
                            break;
                            case "center":
                                nx = bb.tc[0]
                            break;
                            case "right":
                                nx = bb.tr[0]
                            break;
                            case "top":
                                ny = bb.tl[1]
                            break;
                            case "middle":
                                ny = bb.ml[1]
                            break;
                            case "bottom":
                                ny = bb.bl[1]
                            break;
                        }
                    }else{
                        switch(alignment){
                            case "left":
                                nx = (nx - bb.tl[0])
                            break;
                            case "center":
                                nx = (nx - bb.tc[0])
                            break;
                            case "right":
                                nx = (nx - bb.tr[0])
                            break;
                            case "top":
                                ny = (ny - bb.tl[1])
                            break;
                            case "middle":
                                ny = (ny - bb.ml[1])
                            break;
                            case "bottom":
                                ny = (ny - bb.bl[1])
                            break;
                        }
                        floorplan.move_feature(l,nx,ny)
                        floorplan.move_label({l:l,point_address:true})
                        bb = swf_geom.get_shape_bounds({shape:l.warp_util.target})
                        switch(alignment){
                            case "left":
                                nx = bb.tl[0]
                            break;
                            case "center":
                                nx = bb.tc[0]
                            break;
                            case "right":
                                nx = bb.tr[0]
                            break;
                            case "top":
                                ny = bb.tl[1]
                            break;
                            case "middle":
                                ny = bb.ml[1]
                            break;
                            case "bottom":
                                ny = bb.bl[1]
                            break;
                        }
                    }
                })
                floorplan.group_selection_update_container()
            }
            group_selection_pseudo_move(nx,ny){
                let floorplan = this
                floorplan.layers.group_selection.eachLayer((layer)=>{
                    layer.getLayers()[0].d_lat = swf_map.get_feature("group_selection_container","group_container").layer.d_lat
                    layer.getLayers()[0].d_lng = swf_map.get_feature("group_selection_container","group_container").layer.d_lng
                    floorplan.pseudo_move_feature(layer.getLayers()[0],nx,ny)
                })
            }
            group_selection_destroy(){
                let floorplan = this
                floorplan.layers.group_selection.eachLayer((l)=>{
                    floorplan.show_feature(floorplan.get_feature(l.getLayers()[0].attributes.data.original_layer,l.getLayers()[0].attributes.data.original_id).layer)
                })
                floorplan.empty_layer("group_selection_container")
                floorplan.empty_layer("group_selection")
                floorplan.group_selection_bounds = null
                floorplan.params.element.trigger("swf_floorplan:group_destroy")
                floorplan.params.element.trigger("swf_floorplan:group_selection")
            }
            default_item_events_mousedown(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                if(!(floorplan.group_selection_mode) && !(["copy","paste"].includes(floorplan.active_mode)) ){
                    if(floorplan.move_timer){
                        clearTimeout(floorplan.move_timer)
                    }
                    floorplan.move_timer = null
                    if(floorplan["enable_"+floorplan.active_mode]){
                        floorplan["enable_"+floorplan.active_mode](e)
                    }
                    if(floorplan.active_mode=="move"){
                        if(floorplan.move_target){
                            floorplan.move_target.inbound = true
                        }
                        if(typeof floorplan.params.delay_move == "number" && !(floorplan.params.move_delay_radius)){
                            floorplan.move_timer = setTimeout(function(){
                                clearTimeout(floorplan.move_timer)
                                floorplan.move_timer = null
                                if(floorplan.move_target){
                                    try{
                                        if(typeof floorplan.move_target.attributes.data.events.mousemove == "function"){
                                            floorplan.move_target.attributes.data.events.mousemove(e)
                                        }
                                    }catch(error){}
                                    if(typeof floorplan.default_item_events_mousemove == "function"){
                                        floorplan.default_item_events_mousemove(e)
                                    }
                                }
                            },floorplan.params.delay_move*1)
                        }
                    }
                    if(floorplan.active_mode=="select"){
                        floorplan.active_target = e.target
                        floorplan.add_corners({
                            l:floorplan.active_target,
                            pts:["tl","tr","br","bl"],
                            style:"small_box",
                        })
                    }
                }
                if(floorplan.group_selection_mode){
                    floorplan.group_selection_mode_mousedown(floorplan,e)
                }
                floorplan.is_down = true
            }
            default_item_events_mousemove(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                if(floorplan.is_down){
                    floorplan.is_moving = true
                }else{
                    floorplan.is_moving = false
                }
                if(floorplan.is_moving && (floorplan.move_enabled || floorplan.resize_enabled)){
                    floorplan.active_target.d_lat = e.latlng.lat - floorplan.active_target.initial_lat
                    floorplan.active_target.d_lng = e.latlng.lng - floorplan.active_target.initial_lng
                    let nx = e.originalEvent.screenX - floorplan.active_target.initial_x
                    let ny = e.originalEvent.screenY - floorplan.active_target.initial_y
                    if(Math.abs(nx)>=floorplan.params.delay_move_radius || Math.abs(ny)>=floorplan.params.delay_move_radius){
                        if(floorplan.move_timer){
                            clearTimeout(floorplan.move_timer)
                        }
                        floorplan.move_timer = null
                    }else{
                        if(floorplan.active_target.move_inbound == true){
                            floorplan.move_timer = setTimeout(function(){
                                clearTimeout(floorplan.move_timer)
                                floorplan.move_timer = null
                            },10)
                        }
                    }
                    if(floorplan.move_enabled && floorplan.move_timer === null){
                        floorplan.active_target.move_inbound = false
                        floorplan.pseudo_move_feature(floorplan.active_target,nx,ny)
                        if(floorplan.active_target.attributes.data.id == "group_container"){
                            floorplan.group_selection_pseudo_move(nx,ny)
                        }
                    }
                }
            }
            default_item_events_keyup(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                if(floorplan.focus){
                    switch(e.originalEvent.code){
                        case floorplan.params.shortcut_key.quit:
                            floorplan.mode_disable()
                        break;
                    }
                }
            }
            default_item_events_mouseout(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                if(floorplan.is_moving && (floorplan.move_enabled || floorplan.resize_enabled)){
                    floorplan.is_move_and_out = true
                }
            }
            default_item_events_mouseover(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                if(floorplan.is_moving && (floorplan.move_enabled || floorplan.resize_enabled)){
                    if(e.target == floorplan.active_target){
                        floorplan.is_move_and_out = false
                    }
                }else{
                    floorplan.is_move_and_out = false
                }
            }
            default_item_events_mouseup(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                if(!(floorplan.group_selection_mode) && !(["copy","paste"].includes(floorplan.active_mode)) ){
                    if(floorplan.is_moving){
                        if(!(floorplan.move_timer)){
                            if(floorplan.move_enabled){
                                let snap_xy = floorplan.move_feature(floorplan.active_target,floorplan.active_target.d_lng,floorplan.active_target.d_lat,true)
                                if(floorplan.active_target.attributes.data.id == "group_container"){
                                    floorplan.group_selection_move(floorplan.active_target.d_lng+snap_xy[0],floorplan.active_target.d_lat+snap_xy[1])
                                }
                                floorplan.active_target.move_inbound = true
                                floorplan.active_target.d_lat = 0
                                floorplan.active_target.d_lng = 0
                                floorplan.active_target.initial_lat = 0
                                floorplan.active_target.initial_lng = 0
                                floorplan.active_target.initial_x = 0
                                floorplan.active_target.initial_y = 0
                            }
                            floorplan.map.dragging.enable()
                        }
                    }else{
                        floorplan.map.dragging.enable()
                    }
                    if(floorplan.active_target){
                        floorplan.params.element.trigger("swf_floorplan:select_feature",floorplan.get_feature(floorplan.active_target.attributes.data.layer,floorplan.active_target.attributes.data.id))
                    }
                }
                if(floorplan.group_selection_mode){
                    floorplan.group_selection_mode_mouseup(floorplan,e)
                }
                if(floorplan.active_mode == "copy"){
                    floorplan.copy_clipboard = {d:e.target.attributes.data,c:e.target.warp_util.target_bounds.c,t:swf_map.get_shape_type(e.target).t}
                    floorplan.params.element.trigger("swf_floorplan:copy_ready",[floorplan.get_feature(e.target)])
                    if(floorplan.params.with_indicator){
                        floorplan.add_panel({
                            text:`<div style="${floorplan.params.indicator_style}">Item stored into clipboard</div>`,
                            id:'copy',
                            duration:0,
                        })
                    }
                }
                if(floorplan.active_mode == "paste"){
                    floorplan.paste_feature({
                        layer:e.target,
                        data:floorplan.copy_clipboard,
                        geometry:floorplan.copy_geometry,
                        style:floorplan.copy_style,
                    })
                    floorplan.mode_disable()
                }
                if(floorplan.move_timer){
                    clearTimeout(floorplan.move_timer)
                    floorplan.move_timer = null
                }
                let ok_go = true
                if(floorplan.active_target){
                    if(floorplan.active_target.attributes.data.id == "group_container"){
                        ok_go = false
                    }
                }
                if(!(floorplan.cycle_target) && !(floorplan.group_selection_mode) && ok_go){
                    if(floorplan.active_mode){
                        if(floorplan.active_target){
                            let next_layers = floorplan.search_feature({xy:[floorplan.mouseLng,floorplan.mouseLat],layers:floorplan.get_layers(floorplan.active_target.attributes.data.layer)})
                            if(next_layers){
                                let key_array = Object.keys(next_layers)
                                let key = floorplan.active_target.attributes.data.layer + "_" + floorplan.active_target.attributes.data.id
                                if(key_array.length>1){
                                    let i_key = key_array.indexOf(key)
                                    let n_key = i_key
                                    if(i_key<key_array.length-1){
                                        n_key = (i_key+1)
                                    }else{
                                        n_key = 0
                                    }
                                    if(i_key!=n_key){
                                        n_key = key_array[n_key]
                                        if(next_layers[n_key]){
                                            let new_e = {
                                                latlng:{
                                                    lat:e.latlng.lat,
                                                    lng:e.latlng.lng,
                                                },
                                                target:next_layers[n_key],
                                                originalEvent:{
                                                    screenX:e.originalEvent.screenX,
                                                    screenY:e.originalEvent.screenY
                                                }
                                            }
                                            floorplan.cycle_target = true
                                            let ll = floorplan.get_feature(next_layers[n_key])
                                            if(ll.layer.attributes.data.layer == floorplan.active_target.attributes.data.layer){
                                                if(floorplan.active_target.attributes.data.order>ll.layer.attributes.data.order){
                                                    ll.layer.attributes.data.order = (floorplan.max_zindex + 1)
                                                    floorplan.max_zindex++
                                                }
                                                floorplan.bring_feature_forward({feature:ll.layer})
                                                floorplan.set_font_size_layer(ll.layer)
                                                floorplan.default_item_events_mousedown(floorplan,new_e)
                                                floorplan.default_item_events_mouseup(floorplan,new_e)
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }else{
                    floorplan.cycle_target = null
                }
                floorplan.is_down = false
                floorplan.is_moving = false
            }
            "default_item_events_pm:rotate"(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                floorplan.hide_label(floorplan.active_target)
            }
            "default_item_events_pm:rotateend"(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                e.target.attributes.data.rotation = e.target.attributes.data.rotation - e.startAngle + e.angle
                let n_warp_util = new swf_geom({source:e.target.warp_util.source})
                e.target.warp_util.target = n_warp_util.rotate_shape({shape:"source",angle:e.target.attributes.data.rotation})
                floorplan.recalc_geometry(e.target)
                floorplan.rotate_label({l:e.target})
                floorplan.params.element.trigger("swf_floorplan:change_feature",[e.target.attributes.data.layer,e.target.attributes.data.id])
                floorplan.params.element.trigger("swf_floorplan:idle")
                floorplan.update_minimap()
            }
            "default_item_events_pm:markerdrag"(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                floorplan.rotate_label({l:e.target})
            }
            "default_item_events_pm:markerdragend"(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                if(!(e.target.pm.rotateEnabled())){
                    floorplan.rotate_label({l:e.target})
                    floorplan.recalc_geometry(e.target)
                    floorplan.params.element.trigger("swf_floorplan:change_feature",[e.target.attributes.data.layer,e.target.attributes.data.id])
                    floorplan.params.element.trigger("swf_floorplan:idle")
                    floorplan.update_minimap()
                }
            }
        }
