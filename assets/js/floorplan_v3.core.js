        var swf_map;
        var swf_floorplan_main = class extends swf_class_utils{
            /*SWF_FLOORPLAN_MAIN** Floorplan main display
                Constructor
                    element : _jQuery_Element_ Element of map placement
                    *height : _Number_ Height of floorplan
                    *width : _Number_ Width of floorplan
                    *image : _String_ URL of floorplan base image
                    
                    *tolerance : _Number_ tolerance distance on projected length
                    *snap_layers : _Array_of_Layer_Name_ Strings of layer name for snap
                    *snap_grid : _Number_ Size of modulus grid
                    *snap_to_grid : _Boolean_ Flag ro snap to [snap_grid]
                    *default_marker_options : _Leaflet_Marker_Options_
                    *default_poly_options : _Leaflet_Polygon_Options_ OR _Leaflet_Polline_Options_
                    *map_options : _Leaflet_Map_Options_
                    *on_init : _Function_ Callback when map is first initialized
                    *on_draw_start : _Function_ Callback when map is satrting draw mode
                    *on_draw : _Function_ Callback when map is drawing an item
                    *on_draw_end : _Function_ Callback when map is creating item from draw mode

                    *corner_events : _Object_ with key index of event name of corner marker i.e {click:function,dblclick:function}
                    *font_size_array : _Oject_ Object with key of index of zoom level to determine strict scaling {"0":14,...,"20":1,}
                    *grids : _Array_ Levels of available grids
                    *max_bounds : _LatLng_array_ Boundaries of maximum zoom and pan
                    *map_events : _Object_ with key index of event name of map i.e {click:function,dblclick:function}
                    *max_zoom_detail : _Number_ Maximum zoom level on item zoom in : default 5
                    *size_array : _Oject_ Object with key of index of zoom level to determine flexible scaling {"0":x*1,...,"20":x*3}

                    *attributes_include_item:null,
                    *attributes_exclude_item:null,
                    *attributes_include_layer:null,
                    *attributes_exclude_layer:null,

                Properties
                    warp_util : _SWF_GEOM_ Instance of map geometry
                    layers : _Array_of_L.layerGroup_ Layers on map
                    map : _Leaflet_Map_
                    base_image : _L.ImageOverlay_
                    grids : _Array_of_L.layerGroup_ grids on map
                    

                Methods
                    set_mode(mode)
                        mode : _String_ ["move_grid","draw","measure"]
                    set_layer(layer_name)
                        layer_name : _String_ Name of layer for newly created item to be stored into
                    make_layer({info})
                        Make a standarized layer
                        RETURN L.layerGroup
                    add_feature(_Feature_Attributes_)
                        Add floorplan item w/ add_label included
                        _Feature_Attributes_
                        RETURN L.featureGroup
                    add_label(item)
                        item : _Leaflet_Item_ Item which will be applied Label derived from add_feature.params.name
                    add_extra({layer,content})
                        layer : _Leaflet_Item_ Item which will be applied Label derived from add_feature.params.name
                        content : _String_ Content of extra Item
                    add_measurements(item)
                        item : _Leaflet_Item_ Item which will be applied measurements label
                    update_measurements(item)
                        item : _Leaflet_Item_ Item which measurements label will be updated
                    get_feature(item OR layer_name,id)
                        item : _Leaflet_Item_ Item which will be search through map
                        layer_name : _String_ name of layer
                        id : _String_ ID of item
                        RETURN {layer,label,measurement,parent_layer,group,info}
                            layer : _Leaflet_Item_ of target
                            label : _Leaflet_Item_ of label
                            parent_layer : _Leaflet_featureGroup_ Layers emmbeded intp layer target
                            group : _Leaflet_layerGroup_ Layers of parent_layer
                    get_shape_type(feature)
                        feature : _Leaflet_Item_
                        RETURN {t,s,latlngs,xys}
                            t : _String_ ["polygon","line","point","circle","evenpolygon","polycircle"]
                            s : _Leaflet_Item_
                            latlngs : _L_latLngs_ {lat:_Number_,Lng:_Number_}
                            xys : _XYS_Array_  [x:_Number,y:_Number]
                    is_intersect(featureA,featureB)
                        featureA : _Leaflet_Item_
                        featureB : _Leaflet_Item_
                        RETURN _Boolean_
                    search_feature({xy,*radius,*layers,*ignore_visibility})
                        xy : [_LatLng_,_Leaflet_item_,_XY_] Position of search
                        radius : _Number_ Radius of search default : 0
                        layers : _Array_of_Leaflet_layerGroup_
                        ignore_visibility : _Boolean_ Flag to search hidden layer/feature
                        RETURN _Leaflet_Items_
                    debug_point(xy)
                        xy : _XY_Array_ Coordinate of point
                    debug_shape(xys)
                        xys : _XYs_array_ Geometry of shape
                    export_layer(layers)
                        layers : _Array_ OR _String_ OR NULL
                    import_layer(geojson)
                        geojson : _GeoJSON_ OR _Object_
                    remove_grid(grid_name)
                        grid_name : _String_ name of grids
                    add_grid({grids,x,y,sx,sy,dx,dy,*with_tick,*name})
                        grids : _Array_ of sizes in meter
                        x,y : _Number_ position of top left grids
                        sx,sy : _Number_ position of bottom right grids
                        dx,dy : _Number_ offset of grids
                        *with_tick : _Boolean_ Flag if the grids will also create tick marks DEFAULT:false
                        *name : _Striing_ custom name of grids if it is not a florrplan predefined grids
                    show_grid({size,*grid_name})
                        size : _Number_ size of grids
                        *grid_name : _String_ name of grids
                    hide_grid(*grid_name)
                        size : _Number_ size of grids
                        *grid_name : _String_ name of grids
                    destroy()
                    add_panel({text,position,delay,duration,*id})
                        text : _String_ OR _jQuery_Element_
                        position : _String_ ["top left","top center", ... , "middle left"]
                        delay : _Number_ timeout before panel shows up
                        duration : _Number_ timeout before panel disappears
                        *id : _String_ ID of panel
                    remove_panel(id)
                        id : _String_ ID of panel
                    style_layer(layer_name,style_object,*value)
                        layer_name : _String_ name of layer
                        *style_object : _Style_Object_ OR _String_ style
                        *value : _String_ value of style
                    style_feature(feature,style_object,*value)
                        feature : _Leaflet_Feature_
                        *style_object : _Style_Object_ OR _String_ style
                        *value : _String_ value of style
                    add_base_image({image,width,height,resize,rotation,target})
                        image : _Base64_Image_
                        width, height : _Number_ dimension of image
                        *resize : _Number_ factor of resize Default:1
                        *rotation : _Number_ degree of rotation Default:0
                        target : _XYs_Array_ position of image on floorplan
                    export_image({layers,callback,size,mult,padding})
                        layers : _Layers_
                        callback : _Callback_
                        size : _Number_ target size of biggest dimension of image
                        mult : _Number_ factor of upscaling
                        padding : _Number_ padding in px
                    calc_path({start,end,buffer,layers})
                        start : _XY_Array_ OR _Leaflet_Feature_
                        end : _XY_Array_ OR _Leaflet_Feature_
                        layers : _Layers_ of obstacle
                    get_neighbor({layers,layer})
                        Get direct neighbouring features
                        layers : _Layers_ of accounted as neighbor
                        layer : _Leaflet_Feature_
                        RETURN _Layers_
                    get_neighbor_side({layers,layer})
                        Get direct neighbouring features if only touch the sides of feature
                        layers : _Layers_ of accounted as neighbor
                        layer : _Leaflet_Feature_
                        RETURN _Layers_
                    get_parcel({layers,layer})
                        Get parcel of features
                        layers : _Layers_ of accounted as neighbor
                        layer : _Leaflet_Feature_
                        RETURN _Layers_
                    zoom_to_feature(layer_name,id)
                    highlight_feature(layer_name,id)
                    unhighlight_feature(layer_name,id)


                Functions
                    destroy()
                    mode_disable()
                    get_shape_type(feature)
                    #svg_a(*canvas_attribute)
                    #canvas_a(*svg_attribute)
                    
            *******/
            constructor(params=null){
                super(params)
                let swf_map = this
                $.fn.extend({
                    sortby:function(keys){
                        let style = 'order'
                        let process_fc = function(element,style){
                            return parseInt($(element).css(style), 10) || 0
                        }
                        let sort_fc = function(a,b){
                            return a - b
                        }
                        if(typeof keys == "function"){
                            process_fc = keys
                        }else if(typeof keys == "string"){
                            style = keys
                        }else if(keys instanceof Object){
                            if(keys){
                                let default_params = {
                                    sort_fc:sort_fc,
                                    process_fc:process_fc,
                                    style:style,
                                }
                                let params = {...default_params,...keys}
                                sort_fc = params.sort_fc
                                process_fc = params.process_fc
                                style = params.style
                            }
                        }
                        let tho = this
                        return $(tho.toArray().sort(function(a, b) {
                            var orderA = process_fc(a,style);
                            var orderB = process_fc(b,style);
                            return sort_fc(orderA,orderB);
                        }));
                    }
                })
                swf_map.advance_calculation = false
                swf_map.instance_id = swf_class_utils.generate_uuid();
                swf_map.map_init = false
                swf_map.layers = {}
                swf_map.controls = {}
                swf_map.idle = true
                swf_map.idle_timer = null
                swf_map.group_selection_bounds = null
                swf_map.base_image = {}
                swf_map.grids = {}
                swf_map.ticks = {}
                swf_map.search_layer = 'booth'
                swf_map.mode = ""
                swf_map.min_order = Infinity
                swf_map.max_order = Infinity*-1
                let minsize = window.innerHeight;
                if(window.innerWidth<minsize){
                    minsize = window.innerWidth
                }
                minsize = (953/minsize) * minsize
                minsize = minsize/100
                let default_params = {
                    floorplan_id:"",
                    element_id:"",
                    font_size_array:{},
                    size_array:{
                        "0":1,
                        "3":0.6*minsize,
                        "5":1.2*minsize,
                        "6":3*minsize,
                        "20":3*minsize,
                    },
                    grids:[0.5,1,3],
                    grid_x:0,
                    grid_y:0,
                    warp_util:null,
                    affine:null,
                    target:null,
                    target_fc:null,
                    width:null,
                    height:null,
                    image:null,
                    image_size:1,
                    element:null,
                    data:{},
                    tolerance:1,
                    max_zoom_detail:5,
                    highlight_interval:500,
                    highlight_interval_count:0,
                    highlight_color:"#0000FF",
                    indicator_style:"padding:0.5rem 1rem;border-radius:0.5rem;background-color:white",
                    map_options:{
                        scrollWheelZoom:false,
                        smoothWheelZoom:true,
                        smoothSensitivity:1.8,
                        crs:L.CRS.Simple,
                        boxZoom:false,
                        zoomControl:false,
                        attributionControl:false,
                        doubleClickZoom:false,
                        minZoom:-5,
                    },
                    minimap_layers:['booth'],
                    minimap_options:{
                        toggleDisplay:true,
                        minimized:false,
                        position:'bottomright',
                        aimingRectOptions:{
                            color:"blue",
                            weight:1,
                            fillOpacity:0,
                        },
                        mapOptions:{
                            minZoom:-1,
                        }
                    },
                    minimap_minimized:null,
                    tile_options:null,
                    max_bounds:null,
                    attributes_include_item:null,
                    attributes_exclude_item:null,
                    attributes_include_layer:null,
                    attributes_exclude_layer:null,
                    map_events:{

                    },
                    corner_events:{

                    },
                    default_marker_options:{
                        label:1,
                        icon: L.divIcon({
                            className: `floorplan_item_marker_container`,
                            html:   `<div class="floorplan_item_marker" style="position:relative;font-size:28px;pointer-events:none;opacity:1;margin-top:6px;margin-left:6px">
                                        <div style="position:absolute;transform:translate(calc(-50% - 3px),-50%);top:50%;left:50%;">&bull;</div>
                                    </div>`,
                        }),
                        opacity:1,
                        bubblingMouseEvents:false,
                        dragable:false,
                        allowEditing:false,
                        allowRemoval:false,
                        className:"",
                    },
                    default_poly_options:{
                        label:1,
                        weight:1,
                        color:"#333333",
                        opacity:1,
                        fillOpacity:0.8,
                        bubblingMouseEvents:false,
                        dragable:false,
                        allowEditing:false,
                        allowRemoval:false,
                        className:"",
                    },
                    default_group_selection_feature_options:{
                        stroke:true,
                        weight:2,
                        color:"#0000FF",
                        dashArray:[10,10],
                        fill:true,
                        fillColor:"#000000",
                        fillOpacity:0,
                    },
                    search_panel:true,
                    get_image_function:function(fc_object,fc_callback){
                        let server_object = {
                            action:'GET_FLOORPLAN_IMAGE',
                            floorplan_id:fc_object.floorplan_id,
                            name:fc_object.name,
                        }
                        server(server_object,function(r){fc_callback(r)})
                    }
                }
                for(var i=0;i<=20;i++){
                    default_params.font_size_array[String(i)] = "1rem"
                }
                params = {...default_params,...params}
                swf_map.floorplan_id = params.floorplan_id
                if(params.minimap_options !== false){
                    if(params.minimap_options.hasOwnProperty('width') && !params.minimap_options.hasOwnProperty('height')){
                        params.minimap_options.height = (params.height / params.width) * params.minimap_options.width
                    }else if(!params.minimap_options.hasOwnProperty('width') && params.minimap_options.hasOwnProperty('height')){
                        params.minimap_options.width = (params.width / params.height) * params.minimap_options.height
                    }else{
                        params.minimap_options.height = params.element.outerHeight() - (window.screen.height*0.7) - 10
                        params.minimap_options.width = ((params.width / params.height) * params.minimap_options.height) * 1.1
                        params.minimap_options.height = params.minimap_options.height * 1.1
                    }
                }
                swf_map.must_have_attributes = ["name","id"]
                swf_map.attributes_include = params.attributes_include
                swf_map.attributes_exclude = params.attributes_exclude
                if(params.element.hasClass("swf_floorplan")){
                    params.element.data("swf_floorplan").destroy()
                }
                swf_map.pre_built_dom = params.element.get(0).outerHTML
                params.element_id = params.element.get(0).id
                swf_map.params = params
                swf_map.path_size = null
                $.each(params,function(k,v){
                    if(k.match(/^on_/)){
                        if(typeof v == "function")
                        swf_map.on(k.replace("on_",""),v)
                    }
                })
                swf_map.max_zindex = 0
                swf_map.highlights = {}
                swf_map.size_array_keys = Object.keys(params.size_array)
                swf_map.size_array_keys.sort(function(a,b){return parseFloat(a)>parseFloat(b)})
                $.each(swf_map.size_array_keys,function(idx,val){
                    let index = parseFloat(val);
                    let value = params.size_array[String(val)]
                    if(idx<swf_map.size_array_keys.length-1){
                        let i0 = index;
                        let v0 = value;
                        let i1 = swf_map.size_array_keys[idx+1];
                        let v1 = params.size_array[i1];
                        let vd = (v1 - v0) / (i1 - i0)
                        for(var i = i0 ; i <= i1 ; i++){
                            params.font_size_array[String(i)] = v0 + ( (i - i0) * vd )
                        }
                    }
                })

                let source_poly = [
                    [0,params.height],
                    [params.width,params.height],
                    [params.width,0],
                    [0,0],
                ]
                if(params.source){
                    source_poly = params.source
                }
                let target_poly = source_poly
                let warp_util = false
                let ok_go = false
                if(params.warp_util !== null && params.affine === null && params.target === null && params.target_fc === null){
                    if(params.warp_util instanceof swf_geom){
                        warp_util = params.warp_util
                        ok_go = true
                    }
                }else if(params.warp_util === null && params.affine !== null && params.target === null && params.target_fc === null){
                    if(params.affine instanceof Array){
                        target_poly = source_poly.map(function(value,index){
                            return swf_geom.apply_affine({xy:value,matrix:params.affine})
                        })
                        warp_util = new swf_geom({
                            source:source_poly,
                            target:target_poly,
                        })
                        ok_go = true
                    }
                }else if(params.warp_util === null && params.affine === null && params.target !== null && params.target_fc === null){
                    if(source_poly.length == params.target.length){
                        warp_util = new swf_geom({
                            source:source_poly,
                            target:params.target,
                        })
                        ok_go = true
                    }
                }else if(params.warp_util === null && params.affine === null && params.target === null && params.target_fc !== null){
                    if(params.target_fc instanceof Array){
                        target_poly = source_poly.map(function(value,index){
                            let result = value
                            if(params.target_fc[index] == "function"){
                                result = params.target_fc[index](value)
                            }
                            return result
                        })
                        warp_util = new swf_geom({
                            source:source_poly,
                            target:target_poly,
                        })
                        ok_go = true
                    }
                }else{
                    warp_util = new swf_geom({
                        source:source_poly,
                        target:target_poly,
                    })
                    ok_go = true
                }
                swf_map.warp_util = warp_util
                if(params.minimap_options !== false){
                    params.minimap_options.centerFixed = {lat:warp_util.target_pivot[1],lng:warp_util.target_pivot[0]}
                }
                if(params.minimap_minimized !== null){
                    params.minimap_options.minimized = params.minimap_minimized
                }
                swf_map.minimap = null
                // if(params.grid_x === null){
                //     params.grid_x = swf_map.warp_util.target_bounds.tl[0]
                // }
                // if(params.grid_y === null){
                //     params.grid_y = swf_map.warp_util.target_bounds.tl[1]
                // }
                let map = L.map(params.element_id,
                    params.map_options
                )
                if(params.tile_options){
                    // {
                    //     url:'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
                    //     maxZoom: 40,
                    //     maxNativeZoom:19,
                    //     attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>',
                    // }
                    L.tileLayer(params.tile_options.url, {
                        ...params.tile_options
                    }).addTo(map);
                }
                $.each(['markerPane','popupPane','shadowPane','tilePane','tooltipPane'],function(k,v){
                    if(map.getPane(v)){
                        let zIndex = $(map.getPane(v)).css('zIndex')*1
                        if(!isNaN(zIndex)){
                            map.getPane(v).style.zIndex = zIndex*1000
                        }
                    }
                })
                map.createPane('swf_pane_always_top')
                map.getPane('swf_pane_always_top').style.zIndex = 900000
                map.createPane('swf_pane_draw')
                map.getPane('swf_pane_draw').style.zIndex = 1000
                map.createPane('swf_pane_always_bottom')
                map.getPane('swf_pane_always_bottom').style.zIndex = 500
                $.each(params.map_events,function(indexe,valuee){
                    let map_event_name = "default_map_events_"+indexe.join("_")
                    if(swf_map[map_event_name]){
                        map.on(indexe,function(e){
                            swf_map[map_event_name](floorplan,e)
                            valuee(e)
                        })
                    }else{
                        map.on(indexe,function(e){
                            valuee(e)
                        })
                    }
                })
                $.each(swf_map.get_methods(),function(index,value){
                    if(value.match("default_map_events_")){
                        let map_event_name = value.replace("default_map_events_","").split("_").join(" ")
                        if(!params.map_events.hasOwnProperty(map_event_name)){
                            map.on(String(map_event_name),function(e){
                                swf_map[value](e)
                            })
                        }
                    }
                })
                swf_map.set_font_size_init()
                let map_bounds = [
                    swf_geom.swap_vertices(warp_util.target_bounds.tl),
                    swf_geom.swap_vertices(warp_util.target_bounds.br),
                ]
                map.fitBounds(map_bounds)
                if(params.max_bounds){
                    map.setMaxBounds(params.max_bounds)
                }else{
                    map.setMaxBounds([
                        [params.height*3,params.width*-3],
                        [params.height*-3,params.width*3]
                    ])
                }
                $.each(params.data,function(index,value){
                    swf_map[index] = value
                })
                if(params.image){
                    if(typeof params.image == "string"){
                        swf_map.add_base_image({
                            image:(params.image.match("data:image/png;base64,")?params.image:`data:image/png;base64,${params.image}`),
                            resize:params.image_size,
                            rotation:warp_util.rotation,
                            x:map_bounds[0][1],
                            y:map_bounds[0][0],
                            width:params.width,
                            height:params.height,
                        })
                    }else{
                        swf_map.add_base_image({
                            image:params.image.image,
                            resize:params.image.resize,
                            rotation:params.image.rotation,
                            x:params.image.x,
                            y:params.image.y,
                            width:params.image.width,
                            height:params.image.height,
                            ver:params.image.ver,
                        })
                    }
                }else{
                    swf_map.add_base_image({
                        image:swf_floorplan.render_solid_image({
                            width:params.width,
                            height:params.height,
                            color:"#ffffff",
                        }),
                        resize:params.image_size,
                        rotation:warp_util.rotation,
                        x:map_bounds[0][1],
                        y:map_bounds[0][0],
                        width:params.width,
                        height:params.height,
                    })
                }
                swf_map.max_zoom_detail = params.max_zoom_detail
                swf_map.tolerance = params.tolerance
                swf_map.font_sizes = params.font_size_array
                swf_map.xys = {
                    xs:[],
                    ys:[],
                    ls:{},
                }
                swf_map.map = map
                swf_map.make_layer({name:"draw",draw_mode:["point","line","rectangle","polygon","evenpolygon","circle","polycircle","clipcircle"],pane:'swf_pane_always_top',ignore_callback:true,set_font_size:false,})
                swf_map.make_layer({name:"group_selection",draw_mode:["point","line","rectangle","polygon","evenpolygon","circle","polycircle","clipcircle"],pane:'swf_pane_always_top',ignore_callback:true,set_font_size:false,})
                swf_map.make_layer({name:"group_selection_container",draw_mode:["polygon"],pane:'swf_pane_always_top',ignore_callback:true,set_font_size:false,})
                swf_map.make_layer({name:"measure",draw_mode:["polygon"],append:true,feature_options:{fillOpacity:0.2},pane:'swf_pane_always_top',ignore_callback:true,set_font_size:false,})
                swf_map.make_layer({name:"move_grid",draw_mode:["polygon"],append:true,feature_options:{fillOpacity:1},pane:'swf_pane_always_top',ignore_callback:true,set_font_size:false,})
                swf_map.make_layer({name:"swf_path",draw_mode:["line"],append:true,feature_options:{color:"#0000FF",weight:2,dashArray:null},pane:'swf_pane_always_top',ignore_callback:true,set_font_size:false,})
                swf_map.make_layer({name:"swf_path_marker",draw_mode:["line"],append:true,pane:'swf_pane_always_top',ignore_callback:true,set_font_size:false,})
                swf_map.make_layer({name:"swf_image",draw_mode:["rectangle"],append:true,pane:'swf_pane_always_top'})
                swf_map.add_grid({
                    grids:params.grids,
                    x:0,
                    y:params.height,
                    sx:params.width,
                    sy:0,
                    dx:params.grid_x,
                    dy:params.grid_y,
                })
                let grid_pts = swf_map.grids["grid_"+String(swf_map.params.grids[0])].getLayers()[0].getLatLngs()
                if(grid_pts){
                    swf_map.tolerance = swf_geom.calc_distance([[grid_pts[0].lng,grid_pts[0].lat],[grid_pts[1].lng,grid_pts[1].lat]])*4
                }
                params.element.addClass("swf_floorplan")
                params.element.data("swf_floorplan",swf_map)
                if(params.search_panel){
                    swf_map.add_panel({
                        text:render_search_booth(),
                        position:"top left",
                        id:"search_booth",
                        duration:0,
                    })
                }
            }
            static floorplan_server = function(object_param, callback=null) {
                let tab_id                                                                      =   get_tab_id();
                object_param.tab_id                                                             =   tab_id;
                if (!object_param.hasOwnProperty("file_name")) {
                    object_param.file_name                                                      =   "swf_controller";
                }
                if (!object_param.hasOwnProperty("ajax_token") || object_param?.ajax_token.length < 8){
                    if(sessionStorage.hasOwnProperty('ajax_token')){
                        object_param['ajax_token']                                     		    = 	get_short_memory('ajax_token');
                    }else{
                        return
                    }
                }

                for (const key in object_param) {
                    if (object_param.hasOwnProperty(key)) {
                        const value                                                             =   object_param[key];
                        if (typeof value === 'object' && value !== null) {
                            object_param[key]                                                   =   JSON.stringify(value);
                        }
                    }
                }

                var swf_file_name_array 													    =	['swf_controller','swf_image','swf_core'];
                if(swf_file_name_array.includes(object_param.file_name)){
                    var file																    = 	`/controllers/${object_param.file_name}.php`;
                }else{
                    var file 																    =	`/controllers/${object_param.file_name}.php`;
                }
                return $.post(file, object_param,function(r){
                    if(typeof(callback) == "function"){
                        callback(r)
                    }
                },'json')
            }
            default_map_events_dblclick(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                floorplan.unhighlight_feature()
            }
            add_guide_line(){
                let floorplan = this
                if(floorplan.xys.ys.length>0 && floorplan.xys.xs.length>0){

                    let adj_y = Math.closest(floorplan.xys.ys,floorplan.mouseLat)
                    let index_y = "y_"+adj_y.toFixed(8)
                    let adj_y_d = floorplan.calc_distance_px({lat:floorplan.mouseLat,lng:floorplan.mouseLng},{lat:adj_y,lng:floorplan.mouseLng})
                    let adj_x = Math.closest(floorplan.xys.xs,floorplan.mouseLng)
                    let index_x = "x_"+adj_x.toFixed(8)
                    let adj_x_d = floorplan.calc_distance_px({lat:floorplan.mouseLat,lng:floorplan.mouseLng},{lat:floorplan.mouseLat,lng:adj_x})
                    let index_xy = "xy_"+adj_x.toFixed(8)+"_"+adj_y.toFixed(8)
                    let to_add = {}
                    if(adj_y_d<=floorplan.params.control_pm_options.snapDistance){
                        if(!(to_add.hasOwnProperty(index_y))){
                            let pta = {lat:adj_y,lng:floorplan.warp_util.target_bounds.tl[0]}
                            let ptb = {lat:adj_y,lng:floorplan.warp_util.target_bounds.tr[0]}
                            to_add[index_y] = new L.Polyline([pta,ptb])
                        }
                    }
                    if(adj_x_d<=floorplan.params.control_pm_options.snapDistance){
                        if(!(to_add.hasOwnProperty(index_x))){
                            let pta = {lng:adj_x,lat:floorplan.warp_util.target_bounds.tl[1]}
                            let ptb = {lng:adj_x,lat:floorplan.warp_util.target_bounds.br[1]}
                            to_add[index_x] = new L.Polyline([pta,ptb])
                        }
                    }
                    if(adj_y_d<=floorplan.params.control_pm_options.snapDistance && adj_x_d<=floorplan.params.control_pm_options.snapDistance){
                        if(!(to_add.hasOwnProperty(index_xy))){
                            to_add[index_xy] = new L.Marker({lat:adj_y,lng:adj_x},{...floorplan.params.default_marker_options,opacity:0})
                        }
                    }
                    $.each(floorplan.xys.ls,function(ksnap,vsnap){
                        if(!(to_add.hasOwnProperty(ksnap))){
                            floorplan.xys.ls[ksnap].removeFrom(floorplan.map)
                            delete floorplan.xys.ls[ksnap]
                        }
                    })
                    $.each(to_add,function(ksnap,vsnap){
                        if(!(floorplan.xys.ls.hasOwnProperty(ksnap))){
                            floorplan.xys.ls[ksnap] = vsnap
                            floorplan.xys.ls[ksnap].addTo(floorplan.map)
                        }
                    })
                    if(adj_y_d>floorplan.params.control_pm_options.snapDistance && adj_x_d>floorplan.params.control_pm_options.snapDistance){
                        $.each(floorplan.xys.ls,function(kf,vf){
                            vf.removeFrom(floorplan.map)
                            delete floorplan.xys.ls(kf)
                        })
                    }
                }
            }
            remove_guide_line(){
                let floorplan = this
                $.each(floorplan.xys.ls,function(kf,vf){
                    vf.removeFrom(floorplan.map)
                    delete floorplan.xys.ls[kf]
                })
            }
            add_minimap(){
                let floorplan = this
                function iterate_minimap(callback){
                    setTimeout(function(){
                        if(L.Control.MiniMap){
                            callback()
                        }else{
                            setTimeout(function(){
                                iterate_minimap(callback)
                            },100)
                        }
                    },100)
                }
                iterate_minimap(function(){
                    if(floorplan.params.minimap_options !== false){
                        let minimap_layers = floorplan.get_minimap_layer()
                        floorplan.minimap = new L.Control.MiniMap(minimap_layers, floorplan.params.minimap_options).addTo(floorplan.map);
                    }
                })
            }
            hide_minimap(){
                let floorplan = this
                if(floorplan.minimap){
                    $(floorplan.minimap._container).hide()
                }
            }
            show_minimap(){
                let floorplan = this
                if(floorplan.minimap){
                    $(floorplan.minimap._container).show()
                }
            }
            remove_minimap(){
                let floorplan = this
                if(floorplan.minimap){
                    floorplan.minimap.remove()
                    floorplan.minimap = null
                }
            }
            update_minimap(){
                let floorplan = this
                if(floorplan.minimap){
                    let minimap_layers = floorplan.get_minimap_layer()
                    floorplan.minimap.changeLayer(minimap_layers)
                }
            }
            get_minimap_layer(){
                let floorplan = this
                let minimap_layer_names = [...floorplan.params.minimap_layers]
                let minimap_layers = L.layerGroup()
                if(floorplan.base_image.hasOwnProperty('base')){
                    if(floorplan.base_image.base._url){
                        minimap_layers.addLayer(L.imageOverlay(floorplan.base_image.base._url, floorplan.base_image.base.getBounds()))
                    }
                }
                $.each(floorplan.layers,function(k,v){
                    let ok_push = true
                    if(v.attributes.data.hasOwnProperty('public')){
                        if(v.attributes.data.public != 1){
                            ok_push = false
                        }
                    }
                    if(ok_push){
                        if(!minimap_layer_names.includes(v.attributes.data.name)){
                            minimap_layer_names.push(v.attributes.data.name)
                        }
                    }
                })
                $.each(minimap_layer_names,function(k,v){
                    if(floorplan.layers.hasOwnProperty(v)){
                        floorplan.layers[v].eachLayer((l)=>{
                            let f = l.getLayers()[0]
                            let t = swf_map.get_shape_type(f)
                            let lt = null
                            let geom = null
                            switch(t.t){
                                case 'point':
                                    lt = "Marker"
                                    geom = f.getLatLng()
                                break;
                                case 'line':
                                    lt = "Polyline"
                                    geom = f.getLatLngs()
                                break;
                                case 'polygon':
                                    lt = "Polygon"
                                    geom = f.getLatLngs()
                                break;
                            }
                            if(!(f.attributes.data.image)){
                                if(lt){
                                    if(L[lt]){
                                        let feature_options = {...f.attributes.data.feature_options}
                                        if(feature_options.hasOwnProperty('weight')){
                                            if(feature_options.weight>0.5){
                                                feature_options.weight = 0.5
                                            }
                                        }
                                        minimap_layers.addLayer(new L[lt](geom,feature_options))
                                    }
                                }
                            }
                        })
                    }
                })
                $.each(floorplan.base_image,function(k,v){
                    if(k!='base'){
                        minimap_layers.addLayer(L.imageOverlay(v._url, v.getBounds() ))
                    }
                })
                return minimap_layers
            }
            add_base_image(params){
                let floorplan = this
                if(!params.hasOwnProperty('overlay_options')){
                    params.overlay_options = null
                }
                if(!params.hasOwnProperty('name')){
                    params.name = "base"
                }else{
                    let [layer_name,id] = params.name.split("_")
                    if(floorplan.layers.hasOwnProperty(layer_name)){
                        if(params.overlay_options === null){
                            params.overlay_options = {
                                pane:layer_name,
                            }
                        }
                    }
                }
                let ok_generate_ver = false
                if(params.hasOwnProperty('ver')){
                    if(!(params.ver)){
                        ok_generate_ver = true
                    }
                }else{
                    ok_generate_ver = true
                }
                if(ok_generate_ver){
                    params.ver = Date.now()
                }
                let ok_go_process = true
                if(params.ver){
                    let mem_image = get_memory(`${floorplan.floorplan_id}_${params.name}_${params.ver}`)
                    if(mem_image){
                        if(typeof mem_image == "string"){
                            params.image = mem_image
                        }
                    }else{
                        ok_go_process = false
                        if(floorplan.get_image_function){
                            floorplan.get_image_function({floorplan_id:floorplan.floorplan_id,name:params.name},function(response_image){
                                if(response_image){
                                    params.image = response_image
                                    floorplan._add_base_image_process_image(params)
                                }
                            })
                        }
                    }
                }

                if(ok_go_process){
                    floorplan._add_base_image_process_image(params)
                }
            }
            _add_base_image_process_image(params){
                let floorplan = this
                if(floorplan.base_image){
                    if(floorplan.base_image[params.name]){
                        floorplan.base_image[params.name].removeFrom(floorplan.map)
                    }
                }
                let image_warp_util = new swf_geom({
                    source:[
                        [params.x,params.y],
                        [params.x+params.width,params.y],
                        [params.x+params.width,params.y-params.height],
                        [params.x,params.y-params.height],
                    ],
                    buffer:true,
                    save:true,
                })
                image_warp_util.rotate_shape({shape:'source',angle:params.rotation})
                let image_bounds = [
                    swf_geom.swap_vertices(image_warp_util.target_bounds.tl),
                    swf_geom.swap_vertices(image_warp_util.target_bounds.br),
                ]
                // if(Math.min(window.innerWidth, window.innerHeight) < 768 && params.name == "base"){
                //     params.resize = 0.2
                // }
                let base_image_params = {
                    image:params.image,
                    width:params.width,
                    height:params.height,
                    resize:params.resize,
                    rotation:params.rotation,
                    callback:function(image_data){
                        if(image_data){
                            let r = image_data.image
                            if(params.overlay_options === null){
                                floorplan.base_image[params.name] = L.imageOverlay(r, image_bounds );
                            }else{
                                if(params.overlay_options instanceof Object){
                                    floorplan.base_image[params.name] = L.imageOverlay(r, image_bounds, {...params.overlay_options} );
                                    function iterate_image_DOM(){
                                        if(floorplan.base_image[params.name]._image){
                                            if(floorplan.base_image[params.name]._image.style){
                                                floorplan.base_image[params.name]._image.style.zIndex = 201
                                            }
                                        }else{
                                            setTimeout(function(){
                                                iterate_image_DOM()
                                            },10)
                                        }
                                    }
                                    iterate_image_DOM()
                                }
                            }
                            floorplan.base_image[params.name].attributes = {
                                data:{
                                    image:params.image,
                                    x:params.x,
                                    y:params.y,
                                    width:params.width,
                                    height:params.height,
                                    resize:params.resize,
                                    rotation:params.rotation,
                                    target:image_bounds,
                                    ver:params.ver
                                }
                            }
                            try{
                                // set_memory(`${floorplan.floorplan_id}_${params.name}_${params.ver}`,params.image)
                            }catch(e){}
                            floorplan.base_image[params.name].addTo(floorplan.map)
                        }
                        if(params.name == "base"){
                            floorplan.params.element.trigger("swf_floorplan:add_base_image",[params.name])
                        }else{
                            floorplan.params.element.trigger("swf_floorplan:add_image",[params.name])
                        }
                        if(floorplan.add_image_timer){
                            clearTimeout(floorplan.add_image_timer)
                        }
                        floorplan.add_image_timer = setTimeout(function(){
                            if(floorplan.minimap){
                                floorplan.update_minimap()
                            }
                            clearTimeout(floorplan.add_image_timer)
                        },500)
                    }
                }
                floorplan.transform_image(base_image_params)
            }
            static svg_a(canvas_attribute = null){
                let canvas_dict = {
                    "fillStyle":"fill",
                    "globalAlpha":"fill-opacity",
                    "strokeStyle":"stroke",
                    "lineWidth":"stroke-width",
                    "setLineDash":"stroke-dasharray",
                }
                let result = canvas_dict
                if(canvas_dict[canvas_attribute]){
                    reesult = canvas_dict[canvas_attribute]
                }
                return result
            }
            static canvas_a(svg_attribute = null){
                let svg_dict = {
                    "fill":"fillStyle",
                    "fill-opacity":"globalAlpha",
                    "stroke":"strokeStyle",
                    "stroke-width":"lineWidth",
                    "stroke-dasharray":"setLineDash",
                }
                let result = svg_dict
                if(svg_dict[svg_attribute]){
                    reesult = svg_dict[svg_attribute]
                }
                return result
            }
            get_layers(layers=null){
                let floorplan = this
                let result = {}
                if(layers === null){
                    layers = Object.keys(floorplan.layers)
                }else if((typeof layers === "string") || layers.eachLayer){
                    layers = [layers]
                }
                $.each(layers,function(index,value){
                    if(typeof value == "string"){
                        if(floorplan.layers[value]){
                            let k = value
                            let v = floorplan.layers[value]
                            v.eachLayer((l)=>{
                                let f = l.getLayers()[0]
                                let d = f.attributes.data
                                let i = d.layer+"_"+d.id
                                result[i] = f
                            })
                        }
                    }else if(value.eachLayer){
                        value.eachLayer((l)=>{
                            let f = l.getLayers()[0]
                            let d = f.attributes.data
                            let i = d.layer+"_"+d.id
                            result[i] = f
                        })
                    }else if(value.setStyle){
                        let d = value.attributes.data
                        let i = d.layer+"_"+d.id
                        result[i] = value
                    }
                })
                return result
            }
            calc_path(params){
                let floorplan = this
                let default_params = {
                    start:null,
                    end:null,
                    buffer:floorplan.tolerance,
                    mode:null,
                    layers:null,
                    debug:false,
                }
                let default_object = {
                    point:null,
                    feature:null,
                    type:null,
                    flag:false,
                    parcel:[],
                    bounds:null,
                }
                params = {...default_params,...params}
                let buffer = params.buffer
                $.each(["start","end"],function(k,v){
                    if(params[v] instanceof Array){
                        if(!isNaN(params[v][0]*1) && !isNaN(params[v][1]*1)){
                            params[v] = {
                                ...default_object,
                                point:params[v],
                                type:"point",
                                flag:true
                            }
                        }else if((typeof params[v][0] == "string") && !isNaN(params[v][1]*1)){
                            if(floorplan.get_feature(...params[v])){
                                params[v] = {
                                    ...default_object,
                                    feature:floorplan.get_feature(...params[v]),
                                    type:"feature",
                                    flag:true
                                }
                            }
                        }
                    }else if(params[v].attributes){
                        params[v] = {
                            ...default_object,
                            feature:params[v],
                            flag:true,
                        }
                    }else if(params[v].hasOwnProperty("point") || params[v].hasOwnProperty("feature") || params[v].hasOwnProperty("type")){
                        params[v] = {
                            ...default_object,
                            ...params[v]
                        }
                    }
                    if(params[v].type === null){
                        if(params[v].point){
                            params[v].type = "point"
                            params[v].flag = true
                        }else if(params[v].feature){
                            if(params[v].feature.attributes){
                                params[v].type = "feature"
                                params[v].flag = true
                            }
                        }
                    }
                    switch(params[v].type){
                        case "point":
                            let search_feature = floorplan.search_feature({
                                xy:params[v].point,
                                radius:floorplan.tolerance,
                                layers:params.layers
                            })
                            let a_max = null
                            $.each(search_feature,function(ks,vs){
                                if(a_max === null){
                                    a_max = 0
                                }
                                if(vs.attributes.data.area>a_max){
                                    a_max = vs.attributes.data.area
                                    params[v].feature = vs
                                }
                            })
                        break;
                        case "feature":
                            let t = floorplan.get_shape_type(params[v].feature)
                            if(t.t == "point"){
                                params[v].point = params[v].feature.getLatLng()
                            }else{
                                params[v].point = params[v].feature.getCenter()
                            }
                            if(params[v].point){
                                params[v].point = [params[v].point.lng,params[v].point.lat]
                            }
                        break;
                    }
                    if(params[v].feature){
                        let f_parcel = floorplan.get_parcel({layer:params[v].feature})
                        params[v].parcel = f_parcel.layers
                        params[v].bounds = new L.latLngBounds()
                        params[v].bounds = params[v].bounds.extend(params[v].feature.getBounds())
                        $.each(params[v].parcel,function(kp,vp){
                            let vt = floorplan.get_shape_type(vp)
                            params[v].bounds.extend([vt.bb[0],vt.bb[2]].map(swf_geom.swap_vertices))
                        })
                    }
                })
                let great_bbox = null
                let result = null
                let start_point = null
                let end_point = null
                if(params.start.flag && params.end.flag){
                    great_bbox = new L.latLngBounds()
                    start_point = params.start.point
                    end_point = params.end.point
                    if(params.start.feature){
                        let st = floorplan.get_shape_type(params.start.feature)
                        great_bbox.extend([st.bb[0],st.bb[2]].map(swf_geom.swap_vertices))
                        switch(st.t){
                            case "line":
                                $.each(st.xys,function(kx,vx){
                                    if(kx>0){
                                        var intersect_point = swf_geom.calc_intersect_point([st.xys[(kx-1)],vx],[start_point,end_point])
                                        if(intersect_point){
                                            start_point = intersect_point[0]
                                        }
                                    }
                                })
                            break;
                            case "polygon":
                                $.each([...st.xys[0],st.xys[0][0]],function(kx,vx){
                                    if(kx>0){
                                        var intersect_point = swf_geom.calc_intersect_point([st.xys[0][(kx-1)],vx],[start_point,end_point])
                                        if(intersect_point){
                                            start_point = intersect_point[0]
                                        }
                                    }
                                })
                            break;
                        }
                    }else if(params.start.point){
                        great_bbox.extend([params.start.point,params.start.point].map(swf_geom.swap_vertices))
                    }
                    if(params.end.feature){
                        let et = floorplan.get_shape_type(params.end.feature)
                        great_bbox.extend([et.bb[0],et.bb[2]].map(swf_geom.swap_vertices))
                        switch(et.t){
                            case "line":
                                $.each(et.xys,function(kx,vx){
                                    if(kx>0){
                                        var intersect_point = swf_geom.calc_intersect_point([et.xys[(kx-1)],vx],[start_point,end_point])
                                        if(intersect_point){
                                            end_point = intersect_point[0]
                                        }
                                    }
                                })
                            break;
                            case "polygon":
                                $.each([...et.xys[0],et.xys[0][0]],function(kx,vx){
                                    if(kx>0){
                                        var intersect_point = swf_geom.calc_intersect_point([et.xys[0][(kx-1)],vx],[start_point,end_point])
                                        if(intersect_point){
                                            end_point = intersect_point[0]
                                        }
                                    }
                                })
                            break;
                        }
                    }else if(params.end.point){
                        great_bbox.extend([params.end.point,params.end.point].map(swf_geom.swap_vertices))
                    }
                }
                // A* Method Start //
                let MinHeap = class {
                    constructor() {
                        this.heap = [];
                    }

                    push(node) {
                        this.heap.push(node);
                        this.heap.sort((a, b) => a.fScore - b.fScore);
                    }

                    pop() {
                        return this.heap.shift();
                    }

                    isEmpty() {
                        return this.heap.length === 0;
                    }
                }
                function heuristic(a, b) {
                    return Math.sqrt((a[0] - b[0]) ** 2 + (a[1] - b[1]) ** 2);
                }
                function astar(start, end, points,min_length = 1) {
                    const walkablePoints = new Set(points.filter(p => p[2] === 1).map(p => `${p[0]},${p[1]}`));
                    const openSet = new MinHeap();
                    openSet.push({ point: start, fScore: 0 });
                    const cameFrom = new Map();
                    const gScore = new Map();
                    gScore.set(`${start[0]},${start[1]}`, 0);

                    while (!openSet.isEmpty()) {
                        const current = openSet.pop().point;
                        if (current[0] === end[0] && current[1] === end[1]) {
                            const path = [];
                            let temp = `${current[0]},${current[1]}`;
                            while (cameFrom.has(temp)) {
                                path.push(temp.split(',').map(Number));
                                temp = cameFrom.get(temp);
                            }
                            path.push(start);
                            return path.reverse();
                        }
                        const neighbors = [
                            [current[0] + min_length, current[1]],
                            [current[0] - min_length, current[1]],
                            [current[0], current[1] + min_length],
                            [current[0], current[1] - min_length]
                        ];

                        for (const neighbor of neighbors) {
                            const [nx, ny] = neighbor;
                            const neighborKey = `${nx},${ny}`;
                            if (!walkablePoints.has(neighborKey)) continue;

                            const tentativeGScore = (gScore.get(`${current[0]},${current[1]}`) || Infinity) + 1;

                            if (!gScore.has(neighborKey) || tentativeGScore < gScore.get(neighborKey)) {
                                cameFrom.set(neighborKey, `${current[0]},${current[1]}`);
                                gScore.set(neighborKey, tentativeGScore);
                                const fScore = tentativeGScore + heuristic(neighbor, end);
                                openSet.push({ point: neighbor, fScore });
                            }
                        }
                    }
                    return null;
                }
                // A* Method End //

                if(great_bbox){
                    $.each(params.start.parcel,function(k,v){
                        let vt = floorplan.get_shape_type(v)
                        great_bbox.extend([vt.bb[0],vt.bb[2]].map(swf_geom.swap_vertices))
                    })
                    $.each(params.end.parcel,function(k,v){
                        let vt = floorplan.get_shape_type(v)
                        great_bbox.extend([vt.bb[0],vt.bb[2]].map(swf_geom.swap_vertices))
                    })
                    let padded_bbox = new L.latLngBounds([
                        {
                            lat:great_bbox.getNorth() + (buffer),
                            lng:great_bbox.getWest() - (buffer),
                        },
                        {
                            lat:great_bbox.getSouth() - (buffer),
                            lng:great_bbox.getEast() + (buffer),
                        },
                    ])
                    let layers = floorplan.search_in_bounds(padded_bbox,params.layers,true)
                    let temp_outbound_layers = floorplan.search_in_bounds(great_bbox,params.layers,true)
                    let outbound_layers = {}
                    $.each(layers,function(ko,vo){
                        if(!(temp_outbound_layers.hasOwnProperty(ko))){
                            outbound_layers[ko] = vo
                        }
                    })
                    great_bbox.extend([
                        {
                            lat:great_bbox.getNorth() + (buffer/2),
                            lng:great_bbox.getWest() - (buffer/2),
                        },
                        {
                            lat:great_bbox.getSouth() - (buffer/2),
                            lng:great_bbox.getEast() + (buffer/2),
                        },
                    ])
                    let grids = []
                    for(var y=great_bbox.getSouth();y<=great_bbox.getNorth();y+=buffer){
                        for(var x=great_bbox.getWest();x<=great_bbox.getEast();x+=buffer){
                            grids.push([x,y,0])
                        }
                    }
                    let temp_grids = []
                    let accounted_outbound = []
                    $.each(grids,function(k,v){
                        let search_result = floorplan.search_feature({
                            xy:v,
                            radius:buffer/3,
                            layers:layers,
                        })
                        let outbound_search_result = floorplan.search_feature({
                            xy:v,
                            radius:buffer/2,
                            layers:outbound_layers,
                        })
                        if(Object.keys(outbound_search_result).length>0){
                            $.each(outbound_search_result,function(ko,vo){
                                if(!(accounted_outbound.includes(ko))){
                                    accounted_outbound.push(ko)
                                    let prev_point = [v[0]-buffer,v[1]+buffer]
                                    let min_x = null
                                    let min_y = null
                                    if(prev_point[0] < vo.warp_util.target_bounds.bl[0]){
                                        min_x = prev_point[0]
                                    }else{
                                        let d_min_x = Math.abs((prev_point[0] - vo.warp_util.target_bounds.bl[0]) % buffer)
                                        if(d_min_x>=0.5){
                                            d_min_x = d_min_x*-1
                                        }
                                        d_min_x = buffer + d_min_x
                                        min_x = vo.warp_util.target_bounds.bl[0] - d_min_x
                                    }
                                    if(prev_point[1] < vo.warp_util.target_bounds.bl[1]){
                                        min_y = prev_point[0]
                                    }else{
                                        let d_min_y = Math.abs((prev_point[1] - vo.warp_util.target_bounds.bl[1]) % buffer)
                                        if(d_min_y>=0.5){
                                            d_min_y = d_min_y*-1
                                        }
                                        d_min_y = buffer + d_min_y
                                        min_y = vo.warp_util.target_bounds.bl[1] - d_min_y
                                    }

                                    let max_x = null
                                    let max_y = null
                                    if(prev_point[0] > vo.warp_util.target_bounds.tr[0]){
                                        max_x = prev_point[0]
                                    }else{
                                        let d_max_x = Math.abs((vo.warp_util.target_bounds.tr[0] - prev_point[0]) % buffer)
                                        if(d_max_x>=0.5){
                                            d_max_x = d_max_x*-1
                                        }
                                        d_max_x = buffer - d_max_x
                                        max_x = vo.warp_util.target_bounds.tr[0] + d_max_x
                                    }
                                    if(prev_point[1] > vo.warp_util.target_bounds.tr[1]){
                                        max_y = prev_point[0]
                                    }else{
                                        let d_max_y = Math.abs((vo.warp_util.target_bounds.tr[1] - prev_point[1]) % buffer)
                                        if(d_max_y>=0.5){
                                            d_max_y = d_max_y*-1
                                        }
                                        d_max_y = buffer + d_max_y
                                        max_y = vo.warp_util.target_bounds.tr[1] + d_max_y
                                    }
                                    let grido = []
                                    for(var yo=min_y;yo<=max_y;yo+=buffer){
                                        for(var xo=min_x;xo<=max_x;xo+=buffer){
                                            grido.push([xo,yo,0])
                                        }
                                    }
                                    let o_layers = floorplan.search_in_bounds(vo.getBounds(),params.layer,true)
                                    $.each(grido,function(kgo,vgo){
                                        let search_result_o = floorplan.search_feature({
                                            xy:vgo,
                                            radius:buffer/3,
                                            layers:layers,
                                        })
                                        let outbound_search_result_o = floorplan.search_feature({
                                            xy:vgo,
                                            radius:buffer/3,
                                            layers:outbound_layers,
                                        })
                                        let extra_search_result_o = floorplan.search_feature({
                                            xy:vgo,
                                            radius:buffer/3,
                                            layers:o_layers,
                                        })
                                        if(Object.keys(search_result_o).length == 0 && Object.keys(outbound_search_result_o).length == 0 && Object.keys(extra_search_result_o).length == 0){
                                            let ok_go_o = true
                                            if(params.start.bounds){
                                                if(params.start.bounds.contains({lat:vgo[1],lng:vgo[0]})){
                                                    ok_go_o = false
                                                }
                                            }
                                            if(params.end.bounds){
                                                if(params.end.bounds.contains({lat:vgo[1],lng:vgo[0]})){
                                                    ok_go_o = false
                                                }
                                            }
                                            if(ok_go_o){
                                                vgo[2] = 1
                                                temp_grids.push(vgo)
                                                grids.push(vgo)
                                            }
                                        }
                                    })
                                }
                            })
                        }
                        if(Object.keys(search_result).length == 0 && Object.keys(outbound_search_result).length == 0){
                            let ok_go = true
                            if(params.start.bounds){
                                if(params.start.bounds.contains({lat:v[1],lng:v[0]})){
                                    ok_go = false
                                }
                            }
                            if(params.end.bounds){
                                if(params.end.bounds.contains({lat:v[1],lng:v[0]})){
                                    ok_go = false
                                }
                            }
                            if(ok_go){
                                v[2] = 1
                                temp_grids.push(v)
                            }
                        }
                    })
                    if(params.debug){
                        var abc = new L.Polyline([params.start.point,params.end.point].map(swf_geom.swap_vertices),{})
                        abc.addTo(floorplan.map)
                        floorplan.debug_point(swf_geom.swap_vertices(start_point))
                        floorplan.debug_point(swf_geom.swap_vertices(end_point))
                        $.each(temp_grids,function(kg,vg){
                            swf_map.debug_point(swf_geom.swap_vertices(vg),floorplan.params.default_marker_options)
                        })
                        swf_map.debug_point(swf_geom.swap_vertices(start_point))
                        swf_map.debug_point(swf_geom.swap_vertices(end_point))
                    }
                    let adjusted_start_point = swf_geom.closest(start_point,temp_grids)[0]
                    let adjusted_end_point = swf_geom.closest(end_point,temp_grids)[0]
                    let real_start_point = swf_geom.closest(params.start.point,temp_grids)[0]
                    let real_end_point = swf_geom.closest(params.end.point,temp_grids)[0]
                    if(params.debug){
                        swf_map.debug_point(swf_geom.swap_vertices(adjusted_start_point))
                        swf_map.debug_point(swf_geom.swap_vertices(adjusted_end_point))
                        swf_map.debug_point(swf_geom.swap_vertices(real_start_point))
                        swf_map.debug_point(swf_geom.swap_vertices(real_end_point))
                    }
                    let path_evaluate_array = [
                        {s:adjusted_start_point,e:adjusted_end_point,p:astar(adjusted_start_point, adjusted_end_point, grids,params.buffer),},
                        {s:real_start_point,e:adjusted_end_point,p:astar(real_start_point, adjusted_end_point, grids,params.buffer),},
                        {s:adjusted_start_point,e:real_end_point,p:astar(adjusted_start_point, real_end_point, grids,params.buffer),},
                        {s:real_start_point,e:real_end_point,p:astar(real_start_point, real_end_point, grids,params.buffer),},
                    ]
                    let path = null
                    let total_length_weight = Infinity
                    $.each(path_evaluate_array,function(ke,ve){
                        if(ve.p){
                            if(ve.p.length>0){
                                if(path === null){
                                    path = ve.p
                                    start_point = ve.s
                                    end_point = ve.e
                                }
                                let adjusted_total_length = ((swf_geom.calc_distance(ve.p)) + (swf_geom.calc_distance([ve.p[ve.p.length-1],params.end.point])*10) + (swf_geom.calc_distance([ve.p[0],params.start.point])*10))
                                if(adjusted_total_length<total_length_weight){
                                    path = ve.p
                                    start_point = ve.s
                                    end_point = ve.e
                                }
                            }
                        }
                    })
                    let found_path = false
                    if(path){
                        if(path.length>0){
                            found_path = true
                            result = []
                            if(JSON.stringify(start_point) != JSON.stringify(params.start.point)){
                                result.push({
                                    shape_type:"line",
                                    id:Math.round(Math.random()*777)+"_"+Date.now(),
                                    name:"",
                                    layer:"swf_path",
                                    geometry:[params.start.point,start_point].map(swf_geom.swap_vertices),
                                    transform:false,
                                    legacy:false,
                                    feature_options:{
                                        dashArray:[buffer*2,buffer*2]
                                    }
                                })
                            }
                            result.push({
                                shape_type:"line",
                                id:Math.round(Math.random()*777)+"_"+Date.now(),
                                name:"",
                                layer:"swf_path",
                                geometry:path.map(swf_geom.swap_vertices),
                                transform:false,
                                legacy:false,
                            })
                            if(JSON.stringify(end_point) != JSON.stringify(params.end.point)){
                                result.push({
                                    shape_type:"line",
                                    id:Math.round(Math.random()*777)+"_"+Date.now(),
                                    name:"",
                                    layer:"swf_path",
                                    geometry:[end_point,params.end.point].map(swf_geom.swap_vertices),
                                    transform:false,
                                    legacy:false,
                                    feature_options:{
                                        dashArray:[buffer*2,buffer*2]
                                    }
                                })
                            }
                        }
                    }
                    if(!found_path){
                        result = [{
                            shape_type:"line",
                            id:Math.round(Math.random()*777)+"_"+Date.now(),
                            name:"",
                            layer:"swf_path",
                            geometry:[start_point,end_point].map(swf_geom.swap_vertices),
                            transform:false,
                            legacy:false,
                            feature_options:{
                                dashArray:[buffer*2,buffer*2]
                            }
                        }]
                    }
                }
                return result
            }
            static render_solid_image(params){
                let default_params = {
                    height:128,
                    width:128,
                    color:'#ffffff',
                }
                params = {...default_params,...params}
                let canvas = document.createElement("canvas")
                canvas.width = params.width
                canvas.height = params.height
                let context = canvas.getContext("2d")
                context.fillStyle = params.color
                context.fillRect(0,0,params.width,params.height)
                return canvas.toDataURL('image/png')
            }
            export_image(params){
                let default_params = {
                    layers:null,
                    callback:null,
                    view:false,
                    size:1024,
                    mult:10,
                    padding:0,
                }
                params = {...default_params,...params}
                let floorplan = this
                let affine = swf_geom.calc_affine(
                    floorplan.warp_util.target,
                    [
                        [0,0],
                        [floorplan.params.width,0],
                        [floorplan.params.width,floorplan.params.height],
                        [0,floorplan.params.height],
                    ].map((xy)=>{return [xy[0]*params.mult,xy[1]*params.mult]})
                )

                if($("#floorplan_canvas_cube").length==0){
                    let format_html = $(`<div id="floorplan_canvas_cube" style="position:fixed;width:100vw;height:100vh;z-index:999999;top:0;left:0;background-color:white;opacity:${params.view?1:0};">
                        <canvas id="floorplan_canvas">
                        </canvas>
                    </div>`)
                    $("body").append(format_html)
                }
                let canvas = $("#floorplan_canvas").get(0)
                let context = canvas.getContext("2d")
                let base_image_data = floorplan.base_image.base.attributes.data;
                let image = base_image_data.image
                let image_x = base_image_data.x
                let image_y = floorplan.params.height - base_image_data.y
                let image_w = base_image_data.width
                let image_h = base_image_data.height
                let mult_w = 1
                let mult_h = image_h/image_w
                if(image_h>image_w){
                    mult_w = image_w/image_h
                    mult_h = 1
                }
                let base = new Image()

                canvas.width = (image_w*params.mult)
                canvas.height = (image_h*params.mult)
                let base_images = {}
                function iterate_base_image(callback){
                    let result = null
                    setTimeout(function(){
                        if(Object.keys(base_images).length==0){
                            result = true
                        }else{
                            $.each(base_images,function(k,v){
                                if(result === null){
                                    result = true
                                }
                                result = result && v
                            })
                        }
                        if(result){
                            if(typeof callback == "function"){
                                callback()
                            }
                        }else{
                            setTimeout(function(){
                                iterate_base_image(callback)
                            },10)
                        }
                    },10)
                }
                base.onload = function(){
                    context.drawImage(base,0,0,base.width,base.height,0,0,image_w*params.mult,image_h*params.mult)
                    $.each(floorplan.base_image,function(k,v){
                        if(k!="base" && params.layers.includes(k.split("_")[0])){
                            base_images[k] = false
                            let base_v = new Image()
                            base_v.onload = function(){
                                base_images[k] = true
                                let base_v_tl = swf_geom.apply_affine({xy:[v.attributes.data.target[0][1],v.attributes.data.target[0][0]],matrix:affine})
                                let base_v_br = swf_geom.apply_affine({xy:[v.attributes.data.target[1][1],v.attributes.data.target[1][0]],matrix:affine})
                                context.drawImage(base_v,0,0,base_v.width,base_v.height,base_v_tl[0],base_v_tl[1],v.attributes.data.width*params.mult,v.attributes.data.height*params.mult)
                            }
                            base_v.src = v.attributes.data.image
                        }
                    })
                    iterate_base_image(function(){
                        $.each(params.layers,function(kl,vl){
                            floorplan.layers[vl].eachLayer(function(l){
                                let booth = l.getLayers()[0]._path
                                let t = floorplan.get_shape_type(l.getLayers()[0])
                                let s = floorplan.get_feature(l.getLayers()[0])
                                let xys = t.xys
                                switch(t.t){
                                    case "point":
                                        xys = swf_geom.apply_affine({xy:t.xys,matrix:affine})
                                    break;
                                    case "line":
                                        xys = xys.map((xy)=>{return swf_geom.apply_affine({xy:xy,matrix:affine})})
                                    break;
                                    case "polygon":
                                        xys = xys.map((xys)=>{return xys.map((xy)=>{return swf_geom.apply_affine({xy:xy,matrix:affine})})})[0]
                                    break;
                                }
                                let path = new Path2D(swf_geom.points_to_svg(xys,(t.t=="polygon")))
                                $.each(swf_floorplan_main.canvas_a(),function(kc,vc){
                                    let found_attribute = false
                                    if(booth.getAttribute(kc)){
                                        context[vc] = booth.getAttribute(kc)
                                        found_attribute = true
                                    }
                                    if(!found_attribute){
                                        if($(booth).css(kc)){
                                            context[vc] = $(booth).css(kc).replace("px","")
                                        }
                                    }
                                })
                                if(["line","point"].includes(t.t)){
                                    context["globalAlpha"] = 0;
                                }
                                context.fill(path)
                                context.stroke(path)
                                if(s.label){
                                    let label = $(s.label._icon)
                                    let fs = Math.max(image_w,image_h)*(80/2048)
                                    context.font = `${fs}px Arial`
                                    context.fillStyle = label.children(0).children(0).css("color")
                                    let label_rotation = label.children().attr('style').split(/rotate\(/)
                                    let zero_rotation = true
                                    if(label_rotation.length>0){
                                        label_rotation = label_rotation[1].split('deg')
                                        if(label_rotation.length>0){
                                            label_rotation = label_rotation[0]
                                            if(!isNaN(label_rotation*1)){
                                                label_rotation = (label_rotation*1)
                                                zero_rotation = false
                                            }
                                        }
                                    }
                                    if(zero_rotation){
                                        label_rotation = 0
                                    }
                                    let label_xy = [s.label.getLatLng().lng,s.label.getLatLng().lat]
                                    label_xy = swf_geom.apply_affine({xy:label_xy,matrix:affine})
                                    let label_x = label_xy[0]
                                    let label_y = label_xy[1]
                                    if(label_rotation>0){
                                        context.rotate((label_rotation * Math.PI) / 180);
                                        let label_warp_util = new swf_geom({source:[
                                            [0,0],
                                            [label_x,0],
                                            [label_x,label_y],
                                        ]})
                                        let new_label_xy = label_warp_util.rotate_shape({shape:"source",angle:label_rotation,pivot:[0,0]})
                                        label_x = new_label_xy[2][0]
                                        label_y = new_label_xy[2][1]
                                    }
                                    context.fillText(label.children(0).children(0).html(),(label_x)+(fs*0.5),(label_y)+(fs*1.5))
                                    if(label_rotation>0){
                                        context.rotate(((label_rotation*-1) * Math.PI) / 180);
                                    }
                                }
                            })
                        })
                        let n_canvas = document.createElement("canvas")
                        n_canvas.width = (mult_w*params.size)+(params.padding*2)
                        n_canvas.height = (mult_h*params.size)+(params.padding*2)
                        let n_context = n_canvas.getContext("2d")
                        n_context.drawImage(canvas,image_x*params.mult,image_y*params.mult,image_w*params.mult,image_h*params.mult,params.padding,params.padding,mult_w*params.size,mult_h*params.size)
                        if(typeof params.callback == "function"){
                            params.callback(n_canvas.toDataURL('image/png'))
                        }
                        if(params.view===false){
                            if($("#floorplan_canvas_cube").length>0){
                                $("#floorplan_canvas_cube").remove()
                            }
                        }
                    })
                }
                base.src = image
            }
            find_path(params){
                let floorplan = this
                let default_params = {
                    paths:[],
                    buffer:null,
                    layers:null,
                    debug:false,
                }
                params = {...default_params,...params}
                if(params.buffer === null){
                    params.buffer = floorplan.tolerance
                }
                let result = []
                $.each(params.paths,function(k,v){
                    if(k>0){
                        var calc_path_params = {
                            start:params.paths[(k-1)],
                            end:v,
                            buffer:params.buffer,
                            layers:params.layers,
                            debug:params.debug,
                        }
                        var temp_result = floorplan.calc_path(calc_path_params)
                        if(temp_result){
                            $.each(temp_result,function(kr,vr){
                                result.push(vr)
                            })
                        }
                    }
                })
                $.each(result,function(k,v){
                    floorplan.add_feature(v)
                })
                floorplan.remove_panel("pathfinder")
            }
            get_neighbor(params){
                let floorplan = this
                let default_params = {
                    layers:null,
                    layer:null,
                }
                params = {...default_params,...params}
                if(params.layers === null){
                    params.layers = floorplan.search_feature({
                        xy:params.layer,
                        radius:floorplan.tolerance / 100,
                    })
                }
                let n_index = params.layer.attributes.data.layer+"_"+params.layer.attributes.data.id
                if(params.layers.hasOwnProperty(n_index)){
                    delete params.layers[n_index]
                }
                let result = null
                let t = floorplan.get_shape_type(params.layer)
                if(t.t == "polygon" || t.t == "line"){
                    result = []
                    $.each(params.layers,function(k,v){
                        let v_index = v.attributes.data.layer+"_"+v.attributes.data.id
                        if(floorplan.is_intersect(v,params.layer) && n_index != v_index){
                            result.push(v)
                        }
                    })
                }
                return result
            }
            get_neighbor_side(params){
                let floorplan = this
                let default_params = {
                    layers:null,
                    layer:null,
                }
                params = {...default_params,...params}
                if(params.layers === null){
                    params.layers = floorplan.search_feature({
                        xy:params.layer,
                        radius:floorplan.tolerance / 100,
                    })
                }
                let xys = swf_map.get_shape_type(params.layer).xys[0]
                let neighbors = swf_map.get_neighbor({layer:params.layer,layers:params.layers})
                let side_neighbors = []
                let calculated_neighbors = []
                for(var i = 0;i<xys.length;i++){
                    let [k0,v0,k1,v1] = [null,null,null,null]
                    k0 = i
                    v0 = xys[k0]
                    k1 = (i+1)
                    if(k1>=xys.length){
                        k1 = 0
                    }
                    v1 = xys[k1]
                    let lineA = [v0,v1]
                    let temp_side_neighbors = []
                    $.each(neighbors,function(kn,vn){
                        if(v0 && v1){
                            let vn_xys = swf_map.get_shape_type(vn).xys
                            let n_index = vn.attributes.data.layer + "_" + vn.attributes.data.id
                            let intersect = false
                            for(var j=0;j<vn_xys[0].length;j++){
                                let kj0 = j
                                let vj0 = vn_xys[0][kj0]
                                let kj1 = (j+1)
                                if(kj1 >= vn_xys[0].length){
                                    kj1 = 0
                                }
                                let vj1 = vn_xys[0][kj1]
                                let lineB = [vj0,vj1]
                                let line_intersect = swf_geom.calc_intersect_point(lineA,lineB)
                                if(line_intersect){
                                    if(line_intersect.length>=2){
                                        if(line_intersect[0] instanceof Array){
                                            intersect = null
                                            $.each(line_intersect,function(kli,vli){
                                                if(intersect === null){
                                                    intersect = true
                                                }
                                                intersect = intersect && (
                                                    swf_geom.is_point_on_line(vli,lineA) && swf_geom.is_point_on_line(vli,lineA)
                                                )
                                            })
                                        }
                                    }
                                }
                            }
                            if(intersect){
                                if(!calculated_neighbors.includes(kn)){
                                    temp_side_neighbors.push(vn)
                                    calculated_neighbors.push(kn)
                                }
                            }
                        }
                    })
                    side_neighbors.push(temp_side_neighbors)
                }
                return side_neighbors
            }
            get_parcel(params){
                let floorplan = this
                let default_params = {
                    layers:null,
                    layer:null,
                    depth:0,
                }
                params = {...default_params,...params}
                let layers = params.layers
                if(layers === null){
                    layers = floorplan.get_layers(params.layers)
                }
                let first_neighbor = floorplan.get_neighbor({
                    layer:params.layer,
                    layers:layers,
                })
                let result = {}
                $.each(first_neighbor,function(k,v){
                    let n_index = v.attributes.data.layer+"_"+v.attributes.data.id
                    result[n_index] = v
                    if(layers.hasOwnProperty(n_index)){
                        delete layers[n_index]
                    }
                })
                $.each(result,function(k,v){
                    let tmp_result = floorplan.get_parcel({
                        layer:v,
                        layers:layers,
                        depth:(params.depth+1),
                    })
                    if(tmp_result){
                        $.each(tmp_result,function(kt,vt){
                            let vt_index = vt.attributes.data.layer+"_"+vt.attributes.data.id
                            result[vt_index] = vt
                        })
                    }
                })
                if(params.depth === 0){
                    let parcel_layers = []
                    $.each(result,function(k,v){
                        parcel_layers.push(k)
                    })
                    let union_geom = floorplan.get_shape_type(params.layer).xys[0]
                    let while_c = 0
                    let max_c = Object.keys(result).length*2
                    while(parcel_layers.length>0 && while_c<max_c){
                        while_c++
                        let tobe_delete = []
                        $.each(parcel_layers,function(k,v){
                            let tmp_union_geom = swf_geom.union(union_geom,floorplan.get_shape_type(result[v]).xys[0])
                            if(tmp_union_geom){
                                if(tmp_union_geom.length>2){
                                    union_geom = [...tmp_union_geom]
                                    tobe_delete.push(v)
                                }
                            }
                            
                        })
                        let tmp_pls = []
                        $.each(parcel_layers,function(k,v){
                            if(!(tobe_delete.includes(v))){
                                tmp_pls.push(v)
                            }
                        })
                        parcel_layers = [...tmp_pls]
                    }
                    result[params.layer.attributes.data.layer+"_"+params.layer.attributes.data.id] = params.layer
                    $.each(result,function(k,v){
                        v.setStyle({
                            fillColor:"#FF0000",
                        })
                    })
                    result = {
                        layers:result,
                        union:union_geom,
                    }
                }
                return result
            }
            on(event_name,callback){
                let floorplan = this
                let real_event_name = "swf_floorplan:"+event_name
                floorplan.params.element.off(real_event_name)
                floorplan.params.element.on(real_event_name,function(){
                    if(arguments.length>0){
                        let args = [...arguments]
                        floorplan.ready(function(){
                            callback(...args)
                        })
                    }else{
                        floorplan.ready(function(){
                            callback()
                        })
                    }
                })
            }
            off(event_name){
                let floorplan = this
                if(floorplan["on_"+event_name]){
                    floorplan["on_"+event_name] = null
                }
                let real_event_name = "swf_floorplan:"+event_name
                floorplan.params.element.off(real_event_name)
            }
            ready(callback){
                let floorplan = this
                setTimeout(function(){
                    if(floorplan.map_init){
                        callback()
                    }else{
                        setTimeout(function(){
                            floorplan.ready(callback)
                        },100)
                    }
                },1000)
            }
            add_panel(params){
                let floorplan = this
                let default_params = {
                    text:"",
                    position:"top left",
                    delay:0,
                    duration:2000,
                    id:null,
                }
                params = {...default_params,...params}
                params.position = params.position.toLowerCase()
                if(!(params.id)){
                    params.id = "swf_floorplan_text_"+Date.now()
                }
                let main_width = floorplan.params.element.outerWidth()
                let main_height = floorplan.params.element.outerHeight()
                let real_position = ""
                let offset_x = false
                let offset_y = false
                if(params.position.match(/top/)){
                    real_position += "top"
                    if(params.position.match(/center/)){
                        offset_x = true
                        real_position += "left"
                    }
                }
                if(params.position.match(/bottom/)){
                    real_position += "bottom"
                    if(params.position.match(/center/)){
                        offset_x = true
                        real_position += "left"
                    }
                }
                if(params.position.match(/left/)){
                    if(params.position.match(/middle/)){
                        offset_y = true
                        real_position += "bottom"
                    }
                    real_position += "left"
                }
                if(params.position.match(/right/)){
                    if(params.position.match(/middle/)){
                        offset_y = true
                        real_position += "bottom"
                    }
                    real_position += "right"
                }
                if(params.position.match(/center/) && params.position.match(/middle/)){
                    real_position = "bottomleft"
                    offset_x = true
                    offset_y = true
                }
                if(real_position == ""){
                    real_position = "bottomleft"
                    offset_x = true
                    offset_y = true
                }
                let text_on_control = L.Control.extend({
                    options: {
                        position: real_position
                    },
                    onAdd: function (map) {
                        let container = L.DomUtil.create('div', 'leaflet-control-text');
                        L.DomEvent.stopPropagation(container)
                        L.DomEvent.preventDefault(container)
                        L.DomEvent.disableScrollPropagation(container)
                        L.DomEvent.disableClickPropagation(container)
                        let inner_style = ""
                        container.id = params.id
                        if(offset_x || offset_y){
                            container.style.position = "relative"
                            let topright = ""
                            if(offset_x && offset_y){
                                topright = "top:0;right:0;"
                                container.style.pointerEvents = "none"
                            }else if(offset_x && !offset_y){
                                topright = "right:0;"
                            }else if(offset_y && !offset_x){
                                topright = "top:0;"
                            }
                            if(offset_x){
                                container.style.width = `${main_width/2}px`
                            }
                            if(offset_y){
                                container.style.height = `${main_height/2}px`
                            }
                            inner_style = `position:absolute;transform:translate(-50%,-50%);${topright}`
                        }
                        let text = params.text
                        if(params.text instanceof jQuery){
                            if(params.text.parent().length==0){
                                params.text.css({
                                    "position":"unset",
                                    "margin":"unset",
                                    "display":"block",
                                })
                                text = params.text.get(0).outerHTML
                            }else{
                                text = ""
                                setTimeout(function(){
                                    let target = $(`.swf_floorplan_control[control='${params.id}']`)
                                    if(target.length>0){
                                        params.text.detach()
                                        params.text.css({
                                            "position":"unset",
                                            "margin":"unset",
                                            "display":"block",
                                        })
                                        target.append(params.text)
                                    }
                                },params.delay+10)
                            }
                        }
                        container.innerHTML = `<div class="swf_floorplan_control" control="${params.id}" style="${inner_style}">${text}</div>`
                        return container;
                    }
                })
                let text_control = null
                let ok_create = true
                if(floorplan.controls.hasOwnProperty(params.id)){
                    if(floorplan.controls[params.id]){
                        text_control = floorplan.controls[params.id]
                        $(`#${params.id}.leaflet-control .swf_floorplan_control[control='${params.id}']`).html(params.text)
                        ok_create = false
                    }
                }
                if(ok_create){
                    if($(`[id='${params.id}']`).length>1){
                        $(`[id='${params.id}']:not(:last)`).remove()
                    }
                    text_control = new text_on_control();
                    floorplan.controls[params.id] = text_control
                    setTimeout(function(){
                        text_control.addTo(floorplan.map);
                    },params.delay)
                }
                if(text_control){
                    text_control.attributes = {data:{...params,real_position:real_position}}
                    if(params.duration>0){
                        setTimeout(function(){
                            floorplan.remove_panel(params.id)
                        },params.delay+params.duration)
                    }
                }
            }
            remove_panel(id=null){
                let floorplan = this
                if(id===null){
                    id = Object.keys(floorplan.controls)
                }else if(typeof id === "string"){
                    id = [id]
                }
                $.each(id,function(k,v){
                    if(floorplan.controls.hasOwnProperty(v)){
                        if(floorplan.controls[v].remove){
                            floorplan.controls[v].remove()
                            delete floorplan.controls[v]
                        }
                    }
                })
            }
            calc_style_category(feature_attributes_data,object,default_color = null){
                let result = default_color
                if(typeof object === "string"){
                    result = object
                }else{
                    if(Object.keys(object).length>0){
                        for(var i = 0; i<Object.keys(object).length;i++){
                            let index = Object.keys(object)[i]
                            let value = object[index]
                            let mode = "exists"
                            if(swf_floorplan.evaluate_logic(feature_attributes_data,index)){
                                result = value
                                break;
                            }
                        }
                    }
                }
                return result
            }
            static evaluate_logic(data,string){
                let eval_value = null
                let params = string.split("|")
                for(var j=0;j<params.length;j++){
                    let k = j
                    let v = params[j]
                    let tmp_eval_value = null
                    let logic_array = v.split(";")
                    if(data.hasOwnProperty(logic_array[0])){
                        if(logic_array.length>1){
                            if(logic_array[1]!=""){
                                let tmp_value = null
                                if(logic_array[1]=="1"){
                                    tmp_value = true
                                }else if(logic_array[1].match(/^EQ.+/)){
                                    tmp_value = logic_array[1].replace(/^EQ/,"")
                                    switch(tmp_value.toLowerCase()){
                                        case "null":
                                            tmp_value = null
                                        break;
                                        case "true":
                                            tmp_value = true
                                        break;
                                        case "false":
                                            tmp_value = false
                                        break;
                                    }
                                    tmp_eval_value = (data[logic_array[0]] == tmp_value)
                                }else if(logic_array[1].match(/^GT/)){
                                    tmp_value = Number(logic_array[1].replace(/^GT/,""))
                                    tmp_eval_value = (data[logic_array[0]] > tmp_value)
                                }else if(logic_array[1].match(/^GTE/)){
                                    tmp_value = Number(logic_array[1].replace(/^GTE/,""))
                                    tmp_eval_value = (data[logic_array[0]] >= tmp_value)
                                }else if(logic_array[1].match(/^LT/)){
                                    tmp_value = Number(logic_array[1].replace(/^LT/,""))
                                    tmp_eval_value = (data[logic_array[0]] < tmp_value)
                                }else if(logic_array[1].match(/^LTE/)){
                                    tmp_value = Number(logic_array[1].replace(/^LTE/,""))
                                    tmp_eval_value = (data[logic_array[0]] <= tmp_value)
                                }else if(logic_array[1].match(/^LIKE/)){
                                    tmp_value = logic_array[1].replace(/^LIKE/,"")
                                    tmp_eval_value = false
                                    if(data[logic_array[0]].match(new RegExp(tmp_value,"i"))){
                                        tmp_eval_value = true
                                    }
                                }else if(logic_array[1].match(/^NOT/)){
                                    tmp_value = logic_array[1].replace(/^NOT/,"")
                                    switch(tmp_value.toLowerCase()){
                                        case "null":
                                            tmp_value = null
                                        break;
                                        case "true":
                                            tmp_value = true
                                        break;
                                        case "false":
                                            tmp_value = false
                                        break;
                                    }
                                    tmp_eval_value = (data[logic_array[0]] != tmp_value)
                                }
                            }
                        }
                    }
                    if(eval_value === null){
                        eval_value = true
                    }
                    eval_value = eval_value && tmp_eval_value
                }
                return eval_value
            }
            evaluate_logic_layer(string,layers=null){
                let floorplan = this
                let result = []
                $.each(floorplan.get_layers(layers),function(k,v){
                    if(v.attributes){
                        if(v.attributes.data){
                            if(swf_floorplan.evaluate_logic(v.attributes.data,string)){
                                result.push(v.attributes.data)
                            }
                        }
                    }
                })
                return result;
            }
            evaluate_style(params,ignore_style_category=false){
                let floorplan = this
                let default_params = {
                    layer_name:null,
                    id:null,
                    feature_options:null,
                    style_category:null,
                    default_style:{},
                    data:{},
                }
                params = {...default_params,...params}
                if(params.feature_options === null){
                    params.feature_options = {}
                }
                if(Object.keys(floorplan.layers[params.layer_name].feature_options).length == 0){
                    if(Object.keys(params.feature_options).length>0){
                        floorplan.layers[params.layer_name].feature_options = {...params.feature_options}
                        floorplan.layers[params.layer_name].attributes.feature_options = {...params.feature_options}
                    }
                }else{
                    params.feature_options = {...floorplan.layers[params.layer_name].feature_options,...params.feature_options}
                }
                params.feature_options = {...params.default_style,...params.feature_options}
                let style_category = null
                if(params.style_category){
                    if(Object.keys(floorplan.layers[params.layer_name].style_category).length == 0){
                        floorplan.layers[params.layer_name].style_category = {...params.style_category}
                        floorplan.layers[params.layer_name].attributes.data.style_category = {...params.style_category}
                    }
                    style_category = {...params.style_category}
                }else{
                    if(Object.keys(floorplan.layers[params.layer_name].style_category).length > 0){
                        style_category = {...floorplan.layers[params.layer_name].style_category}
                    }
                }
                if(style_category && !ignore_style_category){
                    let calc_category = floorplan.calc_style_category(params.data,style_category,params.feature_options)
                    if(calc_category){
                        params.feature_options = {...params.feature_options,...calc_category}
                    }
                }
                if(Object.keys(floorplan.layers[params.layer_name].feature_options).length == 0){
                    if(Object.keys(params.feature_options).length>0){
                        floorplan.layers[params.layer_name].feature_options = {...params.feature_options}
                        floorplan.layers[params.layer_name].attributes.data.feature_options = {...params.feature_options}
                    }
                }else{
                    $.each(params.feature_options,function(k,v){
                        if(!(floorplan.layers[params.layer_name].feature_options.hasOwnProperty(k))){
                            floorplan.layers[params.layer_name].feature_options[k] = v
                            floorplan.layers[params.layer_name].attributes.data.feature_options[k] = v
                        }
                    })
                }
                return {...params.feature_options}
            }
            static _style(params){
                let default_params = {
                    layer_name:null,
                    id:null,
                    style:null,
                    value:null,
                }
                $(".swf_floorplan").each(function(k,v){
                    if($(v).data("swf_floorplan")){
                        let floorplan = $(v).data("swf_floorplan")
                        if((floorplan.get_feature)){
                            let layer = floorplan.get_feature(prams.layer_name,params.id)
                            if(layer){
                                floorplan.style_feature(layer.layer,params.style,params.value)
                            }
                        }
                    }
                })
            }
            style_feature(feature,style_object,value=null){
                let floorplan = this
                let l_style_object = style_object
                if(value!=null){
                    l_style_object = {}
                    l_style_object[style_object] = value
                    if(feature.setStyle){
                        feature.setStyle(l_style_object)
                    }
                    style_object = {...feature.attributes.data.feature_options,...l_style_object}
                }else{
                    if(JSON.stringify(style_object).match(/NOT|EQ|GT|GTE|LT|LTE/)){
                        if(Object.keys(style_object).length>0){
                            let calc_style = floorplan.calc_style_category(feature.attributes.data,style_object,feature.attributes.data.feature_options)
                            if(calc_style){
                                style_object = {...feature.attributes.data.feature_options,...calc_style}
                            }
                        }
                    }
                    if(feature.setStyle){
                        feature.setStyle(style_object)
                    }
                }
                let layer = floorplan.get_feature(feature)
                if(layer.layer.attributes.data.feature_options.label == 1){
                    let ok_relabel = false
                    if(style_object.hasOwnProperty("label_position")){
                        layer.layer.attributes.data.feature_options.label_position = style_object.label_position
                        ok_relabel = true
                    }
                    if(style_object.hasOwnProperty("label_rotation")){
                        layer.layer.attributes.data.feature_options.label_rotation = style_object.label_rotation
                        ok_relabel = true
                    }
                    if(style_object.hasOwnProperty("lable_color")){
                        layer.layer.attributes.data.feature_options.lable_color = style_object.lable_color
                        $(layer.label._icon.find(".floorplan_item_extra_text")).css("color",style_object.lable_color)
                    }
                    if(!(layer.label)){
                        ok_relabel = false 
                    }
                    if(ok_relabel){
                        layer.label.removeFrom(floorplan.map)
                        layer.label.removeFrom(layer.parent_layer)
                        layer.parent_layer.addLayer(floorplan.add_label(layer.layer))
                        floorplan.set_font_size_layer(layer.layer)
                    }
                }
                if(style_object.hasOwnProperty("label")){
                    if(style_object.label != 1){
                        if(layer.label){
                            layer.label.removeFrom(floorplan.map)
                            layer.label.removeFrom(layer.parent_layer)
                        }
                    }
                }
                feature.attributes.data.feature_options = style_object
            }
            style_layer(layer_name,style_object=null,value=null){
                let floorplan = this
                if(floorplan.layers[layer_name]){
                    if(style_object===null && value===null){
                        style_object = floorplan.layers[layer_name].style_category
                    }
                    if(style_object){
                        floorplan.layers[layer_name].eachLayer((layer)=>{
                            floorplan.style_feature(layer.getLayers()[0],style_object,value)
                        })
                    }
                }
            }
            remove_grid(grid_name){
                let floorplan = this
                if(floorplan.grids.hasOwnProperty(grid_name)){
                    if(floorplan.grids[grid_name].getLayers){
                        floorplan.grids[grid_name].removeFrom(floorplan.map)
                        delete floorplan.grids[grid_name]
                    }
                }
            }
            add_grid(params){
                let floorplan = this
                let default_params = {
                    grids:[],
                    x:0,
                    y:0,
                    sx:0,
                    sy:0,
                    dx:0,
                    dy:0,
                    with_tick:false,
                    name:'',
                }
                params = {...default_params,...params}
                let grids = params.grids
                let with_tick = params.with_tick
                if(params.name){
                    if(params.name.substr(-1)!="_"){
                        params.name = params.name+"_"
                    }
                }
                grids.forEach(function(value,index){
                    if(!floorplan.grids.hasOwnProperty(params.name+"_grid_"+String(value))){
                        floorplan.grids[params.name+"grid_"+String(value)] = floorplan.make_layer({name:params.name+"grid_"+String(value),ignore_callback:true,view:false,edit:false,delete:false,append:false,draw_mode:["line"],pane:'swf_pane_always_bottom',set_font_size:false,})
                        floorplan.ticks[params.name+"tick_"+String(value)] = floorplan.make_layer({name:params.name+"tick_"+String(value),ignore_callback:true,view:false,edit:false,delete:false,append:false,draw_mode:["point"],pane:'swf_pane_always_bottom',set_font_size:false,})
                        floorplan.grids[params.name+"grid_"+String(value)].isVisible = false
                        floorplan.ticks[params.name+"tick_"+String(value)].isVisible = false
                        floorplan.grids[params.name+"grid_"+String(value)].size = value
                        floorplan.ticks[params.name+"tick_"+String(value)].size = value
                        let grid_height_ceil = (Math.ceil(Math.abs(params.sy-params.y)/value)*value)
                        let grid_width_ceil = (Math.ceil(Math.abs(params.sx-params.x)/value)*value)
                        floorplan.grids[params.name+"grid_"+String(value)].tl = [params.x+params.dx,grid_height_ceil+params.dy]
                        floorplan.grids[params.name+"grid_"+String(value)].br = [grid_width_ceil+params.dx,params.x+params.dy]
                        floorplan.grids[params.name+"grid_"+String(value)].warp_util = new swf_geom({
                            source:floorplan.warp_util.transform_shape({
                                shape:[
                                    [params.x,params.y],
                                    [grid_width_ceil,params.y],
                                    [grid_width_ceil,grid_height_ceil],
                                    [params.x,grid_width_ceil],
                                ]
                            }),
                            affine:floorplan.warp_util.affine,
                            save:true,
                            buffer:true
                        })
                        for(var i = 0; i<=grid_width_ceil ; i+=value){
                            let n = Math.ceil((grid_height_ceil / value))
                            let axes_geometry = []
                            for(var l = 0;l<=n;l++){
                                axes_geometry.push([i+params.x+params.dx,(value*l)+params.dy+params.sy])
                            }
                            axes_geometry = floorplan.warp_util.transform_shape({shape:axes_geometry}).map((xy)=>{return [xy[1],xy[0]]})
                            $.each(axes_geometry,function(tick_index,tick){
                                if(with_tick){
                                    floorplan.ticks[params.name+"tick_"+String(value)].addLayer(
                                        new L.Marker(tick,floorplan.params.default_marker_options)
                                    )
                                }
                            })
                            // axes_geometry = [
                            //     [i,0],
                            //     [i,grid_width_ceil]
                            // ]
                            // axes_geometry = floorplan.warp_util.transform_shape({shape:axes_geometry}).map((xy)=>{return [xy[1],xy[0]]})
                            floorplan.grids[params.name+"grid_"+String(value)].addLayer(
                                L.polyline(
                                    axes_geometry,
                                    {
                                        color:"#000000",
                                        opacity:[0.2,0.4,0.6][index],
                                        // (index+1)*0.3
                                        weight:(index+1)*0.5,
                                        interactive:false,
                                    }
                                )
                            )
                        }
                        for(var i = 0; i<=grid_height_ceil ; i+=value){
                            let n = Math.ceil((grid_width_ceil / value))
                            let axes_geometry = []
                            for(var l = 0;l<=n;l++){
                                axes_geometry.push([(value*l)+params.x+params.dx,i+params.sy+params.dy])
                            }
                            axes_geometry = floorplan.warp_util.transform_shape({shape:axes_geometry}).map((xy)=>{return [xy[1],xy[0]]})
                            // axes_geometry = [
                            //     [0,i],
                            //     [grid_height_ceil,i]
                            // ]
                            // axes_geometry = floorplan.warp_util.transform_shape({shape:axes_geometry}).map((xy)=>{return [xy[1],xy[0]]})
                            floorplan.grids[params.name+"grid_"+String(value)].addLayer(
                                L.polyline(
                                    axes_geometry,
                                    {
                                        color:"#000000",
                                        opacity:[0.2,0.4,0.6][index],
                                        weight:(index+1)*0.5,
                                        interactive:false,
                                    }
                                )
                            )
                        }
                    }
                })
            }
            set_mode(mode){
                let floorplan = this
                if(floorplan["mode_"+mode]){
                    floorplan["mode_"+mode]()
                }
            }
            mode_measure(){
                let floorplan = this
                floorplan.mode_disable()
                if(floorplan.layers.measure){
                    $.each(floorplan.layers.measure.getLayers(),function(k,v){
                        floorplan.layers.measure.removeLayer(v)
                    })
                }
                floorplan.active_mode = "measure"
                floorplan.active_layer = "measure"
                floorplan.map.pm.enableDraw("Polygon")
                floorplan.params.element.trigger("swf_floorplan:measure")
            }
            mode_pathfinder(){
                let floorplan = this
                floorplan.mode_disable()
                floorplan.empty_layer("swf_path")
                floorplan.empty_layer("swf_path_marker")
                floorplan.active_mode = "pathfinder"
                floorplan.active_layer = "swf_path_marker"
                floorplan.map.pm.enableDraw("Line")
                floorplan.add_panel({
                    id:"pathfinder",
                    text:`<div style="${floorplan.params.indicator_style}">Draw a line of destinations</div>`,
                    duration:0,
                })
                floorplan.params.element.trigger("swf_floorplan:pathfinder")
            }
            static mode_disable(element=null,layer_name=null){
                if(element===null){
                    $(".swf_floorplan").each(function(index,value){
                        let floorplan = $(value).data("swf_floorplam")
                        if(floorplan){
                            if(floorplan.mode_disable){
                                floorplan.mode_disable()
                            }
                        }
                    })
                }else{
                    let floorplan = element.data("swf_floorplan")
                    if(floorplan){
                        if(floorplan.mode_disable){
                            floorplan.mode_disable(layer_name)
                        }
                    }
                }
            }
            mode_disable(layer_name=null,continuous=false){
                let floorplan = this
                floorplan.remove_guide_line()
                if(floorplan.hide_measurements){
                    floorplan.hide_measurements()
                }
                if(layer_name == "move_grid"){
                    layer_name = null
                }
                floorplan.empty_layer("swf_path_marker")
                floorplan.empty_layer("swf_path")
                if(layer_name === null || continuous === false){
                    if(floorplan.edit_disable){
                        floorplan.edit_disable()
                    }
                }
                floorplan.remove_panel(["move","edit","resize","rotate","draw","pathfinder","merge_feature"])
                if(floorplan.map.pm){
                    if(layer_name===null || continuous === false){
                        floorplan.map.pm.disableDraw()
                    }
                }
                if(floorplan.group_selection_bounds){
                    floorplan.group_selection_destroy()
                    floorplan.params.element.trigger("swf_floorplan:group_destroy")
                    floorplan.params.element.trigger("swf_floorplan:group_selection")
                }
                floorplan.copy_clipboard = null
                if(floorplan.active_mode == "paste"){
                    floorplan.params.element.trigger("swf_floorplan:paste_end")
                    floorplan.remove_panel("paste")
                }
                if(floorplan.active_mode == "duplicate"){
                    floorplan.params.element.trigger("swf_floorplan:duplicate_end")
                    floorplan.remove_panel("duplicate")
                }
                if(floorplan.active_mode == "copy" || floorplan.active_mode == "paste" || floorplan.active_mode == "duplicate"){
                    floorplan.params.element.trigger("swf_floorplan:copy_end")
                    floorplan.remove_panel("copy")
                }
                if(floorplan.remove_corners){
                    floorplan.remove_corners(false)
                }
                if(floorplan.unhighlight_feature){
                    floorplan.unhighlight_feature()
                }
                floorplan.active_layer = layer_name
                floorplan.active_mode = null
                floorplan.params.element.trigger("swf_floorplan:idle")
                if(layer_name && continuous){
                    floorplan.active_mode = "draw"
                }else{
                    floorplan.update_minimap()
                    if(floorplan.mode_select){
                        floorplan.mode_select(layer_name)
                    }
                }
            }
            set_layer(layer_name){
                let floorplan = this
                floorplan.active_layer = layer_name
            }
            is_intersect(shapeA,shapeB,touch=true){
                let floorplan = this
                let result = false
                shapeA = floorplan.get_shape_type(shapeA)
                shapeB = floorplan.get_shape_type(shapeB)
                if(shapeA && shapeB){
                    result = swf_geom.is_intersect(shapeA.xys,shapeB.xys,touch)
                }
                return result
            }
            closest(xy){
                let floorplan = this
                if(xy instanceof Array){
                    xy = (new L.Marker(L.latLng(xy[1],xy[0]),{}))
                }
                let shape = floorplan.get_shape_type(xy)
                let points = shape.xys
                if(shape.t == "polygon"){
                    points = shape.xys[0]
                }
                if(shape.t != "point"){
                    if(xy == floorplan.active_target){
                        points = swf_geom.closest_point([floorplan.mouseLng,floorplan.mouseLat],points)
                    }else{
                        points = swf_geom.calc_centroid(points)
                    }
                }
                let layers = floorplan.search_feature({xy:points,layers:floorplan.snap_layers,radius:floorplan.tolerance})
                let result = {}
                $.each(layers,function(k,v){
                    if(v != xy){
                        result[k] = v
                    }
                })
                return {point:points,layers:result}
            }
            zoom_to_feature(layer_name,id=null){
                let floorplan = this
                let shape = swf_map.get_feature(layer_name,id)
                if(shape){
                    let t = swf_map.get_shape_type(shape.layer)

                    const map                                                       =   swf_map.map;

                    if(t.t == "point"){
                        map.panTo(shape.layer.getLatLng());
                    }else{
                        const bounds                                                =   shape.layer.getBounds();
                        map.fitBounds(bounds, {maxZoom: swf_map.max_zoom_detail, animate: true});
                        map.panTo(bounds.getCenter());
                    }
                }
            }
            unhighlight_feature(layer_name=null,id=null){
                let floorplan = this
                let highlited_items = Object.keys(floorplan.highlights)
                if(layer_name!=null && id!=null){
                    if(floorplan.highlights[layer_name+"_"+id]){
                        highlited_items = [layer_name+"_"+id]
                    }
                }
                $.each(highlited_items,function(k,v){
                    let highlight_object = floorplan.highlights[v]
                    if(highlight_object){
                        if(highlight_object.interval){
                            clearInterval(highlight_object.interval)
                        }
                        if(highlight_object.target.attributes){
                            floorplan.style_feature(highlight_object.target,highlight_object.feature_options.original)
                        }else{
                            highlight_object.target.removeFrom(floorplan.map)
                        }
                    }
                    delete floorplan.highlights[v]
                })
            }
            highlight_feature(layer_name,id=null){
                let floorplan = this
                let shape = swf_map.get_feature(layer_name,id)
                if(shape){
                    let shape_index = shape.layer.attributes.data.layer+"_"+shape.layer.attributes.data.id
                    if(!floorplan.highlights.hasOwnProperty(shape_index)){
                        floorplan.highlights[shape_index] = {
                            interval:null,
                            target:null,
                            c:0,
                            feature_options:{
                                highlight:{},
                                original:{},
                            },
                        }
                    }
                    let t = floorplan.get_shape_type(shape.layer)
                    let highlight_object = floorplan.highlights[shape_index]
                    if(t && highlight_object){
                        highlight_object.c = 0
                        highlight_object.max_c = Infinity
                        highlight_object.feature_options.original = {...shape.layer.attributes.data.feature_options,...highlight_object.feature_options.original}
                        let geom = null
                        switch(t.t){
                            case "point":
                                geom = [swf_geom.extrude_point(t.xys,floorplan.tolerance).map((xy)=>{return [xy[1],xy[0]]})]
                                highlight_object.feature_options.highlight.color = floorplan.params.highlight_color
                                highlight_object.feature_options.highlight.weight = 2
                            break;
                            case "line":
                                highlight_object.feature_options.highlight.color = floorplan.params.highlight_color
                                highlight_object.feature_options.highlight.weight = 4
                            break;
                            case "polygon":
                                highlight_object.feature_options.highlight.fillColor = floorplan.params.highlight_color
                                highlight_object.feature_options.highlight.fillOpacity = 1
                                highlight_object.feature_options.highlight.color = floorplan.params.highlight_color
                                highlight_object.feature_options.highlight.weight = 1
                            break;
                        }
                        if(floorplan.params.highlight_interval_count>0 && floorplan.params.highlight_interval_count < Infinity){
                            highlight_object.max_c = floorplan.params.highlight_interval_count
                        }
                        if(geom){
                            highlight_object.target = new L.Polygon(geom,highlight_object.feature_options.highlight)
                            highlight_object.interval = setInterval(function(){
                                if(highlight_object.c<=highlight_object.max_c){
                                    if(highlight_object.c%2){
                                        highlight_object.target.removeFrom(floorplan.map)
                                    }else{
                                        highlight_object.target.addTo(floorplan.map)
                                    }
                                }else{
                                    // highlight_object.target.removeFrom(floorplan.map)
                                    // clearInterval(highlight_object.interval)
                                    // highlight_object.interval = null
                                    floorplan.unhighlight_feature(shape.layer)
                                }
                                highlight_object.c++
                            },floorplan.params.highlight_interval)
                        }else{
                            highlight_object.target = shape.layer
                            highlight_object.interval = setInterval(function(){
                                if(highlight_object.c<=highlight_object.max_c){
                                    if(highlight_object.c%2){
                                        floorplan.style_feature(shape.layer,highlight_object.feature_options.highlight)
                                    }else{
                                        floorplan.style_feature(shape.layer,highlight_object.feature_options.original)
                                    }
                                }else{
                                    // floorplan.style_feature(shape.layer,highlight_object.feature_options.original)
                                    // clearInterval(highlight_object.interval)
                                    // highlight_object.interval = null
                                    floorplan.unhighlight_feature(shape.layer)
                                }
                                highlight_object.c++
                            },floorplan.params.highlight_interval)
                        }
                    }
                }
            }
            search_feature(params){
                let floorplan = this
                let default_params = {
                    xy:null,
                    radius:0,
                    layers:null,
                    ignore_visibility:false,
                }
                params = {...default_params,...params}
                let result = {}
                let layers = params.layers
                if(params.layers!=null){
                    let tmp_layers = null
                    if(typeof params.layers == "string"){
                        params.layers = [params.layers]
                    }
                    if(params.layers instanceof Array){
                        if(params.layers.length>0){
                            let floorplan_layers = []
                            if(typeof params.layers[0] == "string"){
                                $.each(floorplan.layers,function(group_index,group){
                                    if(params.layers.includes(group_index)){
                                        floorplan_layers.push(group)
                                    }
                                })
                            }else{
                                if(params.layers[0].hasOwnProperty("attributes")){
                                    if(params.layers[0].attributes.data.hasOwnProperty("layer")){
                                        tmp_layers = {}
                                        $.each(params.layers,function(kl,vl){
                                            let n_index = vl.attributes.data.layer + "_" + vl.attributes.data.id
                                            tmp_layers[n_index] = vl
                                        })
                                    }else if(vl.getLayers){
                                        floorplan_layers.push(vl)
                                    }
                                }
                            }
                            if(floorplan_layers.length>0){
                                tmp_layers = {}
                                $.each(floorplan_layers,function(group_index,group){
                                    if(group.isVisible || params.ignore_visibility){
                                        group.eachLayer(function(layer){
                                            if(layer.isVisible || params.ignore_visibility){
                                                let feature = layer.getLayers()[0]
                                                let layer_name = ""
                                                let feature_id = null
                                                let n_index = null
                                                try{
                                                    layer_name = feature.attributes.data.layer
                                                    feature_id = feature.attributes.data.id
                                                    n_index = layer_name+"_"+feature_id
                                                }catch(error){}
                                                if(n_index){
                                                    tmp_layers[n_index] = feature
                                                }
                                            }
                                        })
                                    }
                                })
                            }
                        }
                    }
                    if(tmp_layers){
                        params.layers = tmp_layers
                        layers = tmp_layers
                    }
                }
                let ok_return
                try{
                    if(layers){
                        if(Object.keys(layers).length>0){
                            ok_return = false
                        }
                    }
                }catch(error){}
                if(ok_return){
                    return result
                }
                let xy = params.xy
                let r = params.radius
                if(xy instanceof Array){
                    xy = (new L.latLng(xy[1],xy[0]))
                    xy = (new L.Marker(xy,{}))
                }
                if(xy.getLatLng){
                    if(r>0){
                        let ex_geom = swf_geom.extrude_point([xy.getLatLng().lng,xy.getLatLng().lat],r).map(swf_geom.swap_vertices)
                        let bounds = new L.latLngBounds(ex_geom[0],ex_geom[2])
                        if(params.layers === null){
                            layers = floorplan.search_in_bounds(bounds,null,params.ignore_visibility)
                        }
                        xy = (new L.Polygon([ex_geom],{}))
                    }else{
                        if(params.layers === null){
                            layers = {}
                            $.each(floorplan.layers,function(group_index,group){
                                if(group.isVisible || params.ignore_visibility){
                                    group.eachLayer(function(layer){
                                        if(layer.isVisible || params.ignore_visibility){
                                            let feature = layer.getLayers()[0]
                                            let layer_name = ""
                                            let feature_id = null
                                            let n_index = null
                                            try{
                                                layer_name = feature.attributes.data.layer
                                                feature_id = feature.attributes.data.id
                                                n_index = layer_name+"_"+feature_id
                                            }catch(error){}
                                            if(n_index){
                                                layers[n_index] = feature
                                            }
                                        }
                                    })
                                }
                            })
                        }
                    }
                }else if(xy.getLatLngs){
                    if(params.layers === null){
                        layers = floorplan.search_in_bounds(xy.getBounds(),null,params.ignore_visibility)
                    }
                }
                $.each(layers,function(feature_index,layer){
                    if(floorplan.is_intersect(xy,layer,r>0)){
                        result[feature_index] = layer
                    }
                })
                return result
            }
            search_in_bounds(bounds,layers=null,ignore_visibility=false){
                let floorplan = this
                let result = {}
                if(layers === null){
                    layers = floorplan.layers
                }
                $.each(layers,function(group_index,group){
                    if(group.isVisible||ignore_visibility){
                        group.eachLayer(function(layer){
                            if(layer.isVisible){
                                let feature = layer.getLayers()[0]
                                let layer_name = ""
                                let feature_id = null
                                let n_index = null
                                try{
                                    layer_name = feature.attributes.data.layer
                                    feature_id = feature.attributes.data.id
                                    n_index = layer_name+"_"+feature_id
                                }catch(error){}
                                if(n_index){
                                    let ok_go = false
                                    if(feature.getBounds){
                                        ok_go = bounds.contains(feature.getBounds()) || bounds.intersects(feature.getBounds()) || bounds.overlaps(feature.getBounds())
                                    }else{
                                        ok_go = bounds.contains(feature.getLatLng())
                                    }
                                    if(ok_go){
                                        result[n_index] = feature
                                    }
                                }
                            }
                        })
                    }
                })
                return result
            }
            show_grid(params=null){
                let default_params = {
                    size:null,
                    name:null,
                }
                let size = null
                let name = ''
                if(!isNaN(params*1)){
                    size = params*1
                }else{
                    params = {...default_params,...params}
                    size = params.size
                    if(params.name){
                        if(params.name.substr(-1) != "_"){
                            params.name = params.name+"_"
                        }
                        name = params.name
                    }
                }
                let floorplan = this
                let grids = []
                if(size===null){
                    $.each(floorplan.grids,function(k,v){
                        grids.push(v)
                    })
                }else{
                    if(floorplan.grids.hasOwnProperty(name+"grid_"+String(size))){
                        grids.push(floorplan.grids[name+"grid_"+String(size)])
                    }
                }
                $.each(grids,function(k,v){
                    v.isVisible = true
                    v.addTo(floorplan.map)
                    v.eachLayer((l)=>{l.bringToBack()})
                })
                floorplan.update_snap_grid()
                if(floorplan.snap_grid>0){
                    floorplan.map.pm.setGlobalOptions({snapDistance:floorplan.metertopixel(floorplan.snap_grid)})
                }else{
                    floorplan.map.pm.setGlobalOptions({snapDistance:floorplan.params.control_pm_options.snapDistance})
                }
            }
            hide_grid(params=null){
                let default_params = {
                    size:null,
                    name:null,
                }
                let size = null
                let name = ''
                if(!isNaN(params*1)){
                    size = params*1
                }else{
                    params = {...default_params,...params}
                    size = params.size
                    if(params.name){
                        if(params.name.substr(-1) != "_"){
                            params.name = params.name+"_"
                        }
                        name = params.name
                    }
                }
                let floorplan = this
                let grids = []
                if(size===null){
                    $.each(floorplan.grids,function(k,v){
                        grids.push(v)
                    })
                }else{
                    if(floorplan.grids.hasOwnProperty(name+"grid_"+String(size))){
                        grids.push(floorplan.grids[name+"grid_"+String(size)])
                    }
                }
                $.each(grids,function(k,v){
                    v.isVisible = false
                    floorplan.map.removeLayer(v)
                })
                floorplan.update_snap_grid()
                if(floorplan.snap_grid>0){
                    floorplan.map.pm.setGlobalOptions({snapDistance:floorplan.metertopixel(floorplan.snap_grid)})
                }else{
                    floorplan.map.pm.setGlobalOptions({snapDistance:floorplan.params.control_pm_options.snapDistance})
                }
            }
            move_grid(){
                let floorplan = this
                let pts = floorplan.move_grid_target.getLatLngs()
                let pt1 = [pts[0].lng,pts[0].lat]
                let pt2 = [pts[pts.length-1].lng,pts[pts.length-1].lat]
                pt1 = swf_geom.extrude_point(pt1,floorplan.tolerance)
                pt2 = swf_geom.extrude_point(pt2,floorplan.tolerance)
                let affine = swf_geom.calc_affine(pt1,pt2)
                $.each(floorplan.grids,function(k,v){
                    v.tl = JSON.parse(JSON.stringify(swf_geom.apply_affine({xy:v.tl,matrix:affine})))
                    v.br = JSON.parse(JSON.stringify(swf_geom.apply_affine({xy:v.br,matrix:affine})))
                    v.eachLayer((f)=>{
                        f.setLatLngs(
                            f.getLatLngs().map((ll)=>{
                                let n_latlng = v.warp_util.apply_affine({xy:[ll.lng,ll.lat],matrix:affine})
                                return [n_latlng[1],n_latlng[0]]
                            })
                        )
                        v.warp_util.affine = affine
                        v.warp_util.transform_shape({shape:"target"})
                    })
                })
                floorplan.remove_feature(floorplan.move_grid_target)
                floorplan.active_mode = null
                floorplan.active_layer = null
                floorplan.move_grid_target = null
                floorplan.remove_panel("move_grid")
                floorplan.mode_disable()
            }
            import_layer(geojson){
                let floorplan = this
                if(typeof geojson == "string"){
                    if(JSON.parse(geojson)){
                        geojson = JSON.parse(geojson)
                    }else{
                        geojson = null
                    }
                }
                if(geojson){
                    $.each(geojson.features,function(k,v){
                        if(v.properties){
                            let data = {...v.properties}
                            data.geometry = v.geometry.coordinates.map(swf_geom.swap_vertices)
                            data.legacy = false
                            data.transform = false
                            floorplan.add_feature(data)
                        }
                    })
                    $.each(floorplan.layers,function(k,v){
                        v.addTo(floorplan.map)
                    })
                    floorplan.set_font_size_init()
                }
            }
            export_layer(params){
                let floorplan = this
                let result = false
                let default_params = {
                    layer:null,
                    attributes_include:null,
                    attributes_exclude:null,
                    ignorePublic:false,
                }
                if(typeof params == "string"){
                    if(floorplan.layers[params]){
                        params = {layer:params}
                    }
                }
                params = {...default_params,...params}
                let layers = params.layer
                if(layers === null){
                    layers = []
                    $.each(Object.keys(floorplan.layers),function(k,v){
                        if(!(["draw","group_selection","group_selection_container","measure","move_grid","swf_path","swf_path_marker",].includes(v))){
                            layers.push(v)
                        }
                    })
                }
                if(typeof layers == "string"){
                    layers = [layers]
                }
                if(layers instanceof Array){
                    let tmp_geojson = {type:'FeatureCollection',features:[]}

                    // let tmp_result = new L.layerGroup()
                    if(typeof layers[0] == "string"){
                        $.each(layers,function(k,v){
                            if(floorplan.layers[v].attributes.data.public || params.ignorePublic){
                                floorplan.layers[v].eachLayer((f)=>{
                                    let feature = f.getLayers()[0]
                                    // tmp_result.addLayer(f.getLayers()[0])
                                    let layer_geojson = f.getLayers()[0].toGeoJSON()
                                    layer_geojson.properties = {}
                                    let group = floorplan.layers[feature.attributes.data.layer]
                                    let attributes_include = [...floorplan.must_have_attributes,...feature.must_have_attributes]
                                    if(params.attributes_include){
                                        attributes_include = [...attributes_include,...params.attributes_include]
                                    }else{
                                        if(floorplan.attributes_include_item){
                                            attributes_include = [...attributes_include,...floorplan.attributes_include_item]
                                        }
                                        if(group.attributes.data.attributes_include_item){
                                            attributes_include = [...attributes_include,...group.attributes.data.attributes_include_item]
                                        }
                                    }
                                    let attributes_exclude = []
                                    if(params.attributes_exclude){
                                        attributes_exclude = [...params.attrbutes_exclude]
                                    }else{
                                        if(floorplan.attributes_exclude_item){
                                            attributes_exclude = [...floorplan.attributes_exclude_item]
                                        }
                                        if(group.attributes.data.attributes_exclude_item){
                                            attributes_exclude = [...group.attributes.data.attributes_exclude_item]
                                        }
                                    }
                                    attributes_include.push('feature_options')
                                    $.each(attributes_include,function(ky,vl){
                                        layer_geojson.properties[vl] = null
                                        let valx = feature.attributes.data[vl]
                                        if((valx)){
                                            layer_geojson.properties[vl] = valx
                                        }else if(valx * 1 == 0){
                                            layer_geojson.properties[vl] = valx
                                        }
                                    })
                                    $.each(attributes_exclude,function(ky,vl){
                                        if(!attributes_include.includes(ky)){
                                            delete layer_geojson.properties[ky]
                                        }
                                    })
                                    tmp_geojson.features.push(layer_geojson)
                                })
                            }
                        })
                    }
                    // let tmp_geojson = tmp_result.toGeoJSON()
                    // $.each(tmp_result.getLayers(),function(k,v){
                    //     tmp_geojson.features[k].properties = {}
                    //     let group = floorplan.layers[v.attributes.data.layer]
                    //     let attributes_include = [...floorplan.must_have_attributes,...v.must_have_attributes]
                    //     if(params.attributes_include){
                    //         attributes_include = [...attributes_include,...params.attributes_include]
                    //     }else{
                    //         if(floorplan.attributes_include_item){
                    //             attributes_include = [...attributes_include,...floorplan.attributes_include_item]
                    //         }
                    //         if(group.attributes.data.attributes_include_item){
                    //             attributes_include = [...attributes_include,...group.attributes.data.attributes_include_item]
                    //         }
                    //     }
                    //     let attributes_exclude = []
                    //     if(params.attributes_exclude){
                    //         attributes_exclude = [...params.attrbutes_exclude]
                    //     }else{
                    //         if(floorplan.attributes_exclude_item){
                    //             attributes_exclude = [...floorplan.attributes_exclude_item]
                    //         }
                    //         if(group.attributes.data.attributes_exclude_item){
                    //             attributes_exclude = [...group.attributes.data.attributes_exclude_item]
                    //         }
                    //     }
                    //     attributes_include.push('feature_options')
                    //     $.each(attributes_include,function(ky,vl){
                    //         tmp_geojson.features[k].properties[vl] = null
                    //         let valx = v.attributes.data[vl]
                    //         if((valx)){
                    //             tmp_geojson.features[k].properties[vl] = valx
                    //         }else if(valx * 1 == 0){
                    //             tmp_geojson.features[k].properties[vl] = valx
                    //         }
                    //     })
                    //     $.each(attributes_exclude,function(ky,vl){
                    //         if(!attributes_include.includes(ky)){
                    //             delete tmp_geojson.features[k].properties[ky]
                    //         }
                    //     })

                    // })
                    // if(tmp_result.getLayers().length>0){
                    //     result = tmp_geojson
                    // }
                    result = tmp_geojson
                    // tmp_result = null
                }
                return result
            }
            make_layer(params=null){
                let floorplan = this
                let default_params = {
                    ids:{},
                    style_category:{},
                    feature_options:{},
                    ignore_callback:false,
                    delete:true,
                    edit:true,
                    view:true,
                    append:true,
                    draw_mode:[],
                    shape:null,
                    attributes_include_layer:null,
                    attributes_exclude_layer:null,
                    attributes_include_item:null,
                    attributes_exclude_item:null,
                    events:null,
                    order:null,
                    pane:null,
                    set_font_size:true,
                    default_properties:null,
                }
                params = {...default_params,...params}
                if(params.order === null){
                    if(params.pane === null){
                        params.pane = "swf_pane_draw"
                        params.order = $(floorplan.map.getPane("swf_pane_draw")).css("zIndex")
                    }
                }else{
                    if(params.pane === null){
                        let found = false
                        $.each(floorplan.map.getPanes(),function(kp,vp){
                            if($(vp).css("zIndex") == params.order){
                                params.pane = kp
                                found = true
                            }
                        })
                        if(!found){
                            params.pane = params.name
                        }
                    }
                }
                if(params.pane!=null){
                    let create_pane = false
                    if(!(floorplan.map.getPane(params.pane))){
                        floorplan.map.createPane(params.pane)
                        create_pane = true
                    }
                    if(params.order){
                        $(floorplan.map.getPane(params.pane)).css({"zIndex":params.order})
                    }else if(params.order === null){
                        if(create_pane){
                            if(floorplan.max_order<=1000){
                                params.order = 2000
                            }else{
                                params.order = floorplan.max_order+1000
                            }
                        }else{
                            params.order = $(floorplan.map.getPane(params.pane)).css("zIndex")*1
                        }
                    }
                }
                if(params.order<floorplan.min_order && params.order>=1000){
                    floorplan.min_order = params.order
                }
                if(params.order>floorplan.max_order && params.order<900000){
                    floorplan.max_order = params.order
                }
                if(params.attributes_include_layer === null){
                    if(floorplan.params.attributes_include_layer){
                        params.attributes_include_layer = [...params.attributes_include_layer,...floorplan.params.attributes_include_layer]
                    }
                }
                if(params.attributes_exclude_layer === null){
                    if(floorplan.params.attributes_exclude_layer){
                        params.attributes_exclude_layer = [...params.attributes_exclude_layer,...floorplan.params.attributes_exclude_layer]
                    }
                }
                if(params.shape===null){
                    if(params.draw_mode.length>0){
                        params.shape = []
                    }
                    if(params.draw_mode.includes("point")){
                        params.shape.push("point")
                        if(params.draw_mode.length>1){
                            params.shape = ["polygon"]
                        }
                    }else{
                        params.shape = ["polygon"]
                    }
                }
                params.attributes = { data : {...params} }
                let result = L.layerGroup()
                result.must_have_attributes = ["name","id"]
                result.attributes = params.attributes
                $.each(params,function(index,value){
                    result[index] = value
                })
                result.isVisible = params.view
                if(!params.ignore_callback){
                    if(floorplan.params){
                        floorplan.params.element.trigger("swf_floorplan:add_layer",[params.attributes.data.name])
                    }
                }
                if(params.view){
                    floorplan.ready(function(){
                        result.addTo(floorplan.map)
                    })
                }
                if(params.append){
                    floorplan.layers[params.name] = result
                }
                return result
            }
            order_layer(layer_name,order){
                let floorplan = this
                if(floorplan.layers[layer_name]){
                    if(floorplan.map.getPane(layer_name)){
                        floorplan.layers[layer_name].order = order
                        floorplan.layers[layer_name].attributes.data.order = order
                        $(floorplan.map.getPane(layer_name)).css({"zIndex":order})
                        if(order<floorplan.min_order && order>=1000){
                            floorplan.min_order = order
                        }
                        if(order>floorplan.max_order && order<900000){
                            floorplan.max_order = order
                        }
                    }
                }
            }
            hide_layer(layer_name){
                let floorplan = this
                if(floorplan.layers.hasOwnProperty(layer_name)){
                    floorplan.layers[layer_name].isVisible = false
                    floorplan.layers[layer_name].removeFrom(floorplan.map)
                }
            }
            show_layer(layer_name){
                let floorplan = this
                if(floorplan.layers.hasOwnProperty(layer_name)){
                    floorplan.layers[layer_name].isVisible = true
                    floorplan.layers[layer_name].addTo(floorplan.map)
                }
            }
            static destroy(){
                $(".swf_floorplan").each(function(index,value){
                    let floorplan = $(value).data("swf_floorplan")
                    floorplan.destroy()
                })
            }
            destroy(){
                let floorplan = this
                if(floorplan.move_timer){
                    clearTimeout(floorplan.move_timer)
                    floorplan.move_timer = null
                }
                floorplan.map.eachLayer(function(l){
                    l.off()
                    floorplan.map.removeLayer(l)
                })
                floorplan.map.off()
                floorplan.map.remove()
                floorplan.params.element.removeClass("swf_floorplan")
                floorplan.params.element.data("swf_floorplan","")
                floorplan.params.element.parent().html(floorplan.pre_built_dom)
            }
            static get_shape_type(shape,tolerance=0.001){
                let result = false
                let latlngs = null
                let xys = null
                let bounds = null
                let mapc = null
                let screenc = null
                if(shape.getLatLngs){
                    latlngs = shape.getLatLngs()
                    if(latlngs.length>0){
                        if(latlngs[0].hasOwnProperty('lat')){
                            result = "line"
                            xys = latlngs.map((xy)=>{return [xy.lng,xy.lat]})
                            bounds = swf_geom.get_shape_bounds({shape:xys})
                            bounds = [
                                bounds.tl,
                                bounds.tr,
                                bounds.br,
                                bounds.bl
                            ]
                        }else if(latlngs[0].length){
                            if(latlngs[0][0].hasOwnProperty('lat')){
                                result = "polygon"
                                xys = latlngs.map((lls)=>{ return (lls.map((xy)=>{return [xy.lng,xy.lat]})) })
                                bounds = swf_geom.get_shape_bounds({shape:xys[0]})
                                bounds = [
                                    bounds.tl,
                                    bounds.tr,
                                    bounds.br,
                                    bounds.bl
                                ]
                            }
                        }
                    }
                }else if(shape.getLatLng){
                    latlngs = shape.getLatLng()
                    if(latlngs.hasOwnProperty('lat')){
                        result = "point"
                        xys = [latlngs.lng,latlngs.lat]
                        bounds = swf_geom.extrude_point(xys,tolerance)
                    }
                }
                if(result){
                    result = {t:result,latlngs:latlngs,xys:xys,s:shape,bb:bounds}
                }
                return result
            }
            get_shape_type(shape){
                let floorplan = this
                return swf_floorplan_main.get_shape_type(shape,floorplan.tolerance)
            }
            static get_shape_position(shape,tolerance=0.001){
                let result = false
                let t = swf_floorplan_main.get_shape_type(shape,tolerance)
                let c = null
                if(t){
                    switch(t.t){
                        case "point":
                            result = {
                                screenX:shape._icon.getBoundingClientRect().x + (shape._icon.getBoundingClientRect().width/2),
                                screenY:shape._icon.getBoundingClientRect().y + (shape._icon.getBoundingClientRect().height/2),
                                latlng:{
                                    lat:t.xys[1],
                                    lng:t.xys[0],
                                },
                            }
                        break;
                        case "line":
                            c = swf_geom.calc_centroid(t.xys)
                            result = {
                                screenX:shape._path.getBoundingClientRect().x + (shape._path.getBoundingClientRect().width/2),
                                screenY:shape._path.getBoundingClientRect().y + (shape._path.getBoundingClientRect().height/2),
                                latlng:{
                                    lat:c[1],
                                    lng:c[0],
                                },
                            }
                        break;
                        case "polygon":
                            c = swf_geom.calc_centroid(t.xys[0])
                            result = {
                                screenX:shape._path.getBoundingClientRect().x + (shape._path.getBoundingClientRect().width/2),
                                screenY:shape._path.getBoundingClientRect().y + (shape._path.getBoundingClientRect().height/2),
                                latlng:{
                                    lat:c[1],
                                    lng:c[0],
                                },
                            }
                        break;
                    }
                }
                return result
            }
            get_shape_position(shape){
                let floorplan = this
                return swf_floorplan_main.get_shape_position(shape,floorplan.tolerance)
            }
            default_map_events_load(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                if(floorplan){
                    floorplan.map_init = true
                    floorplan.params.element.trigger("swf_floorplan:init")
                }
            }
            default_map_events_zoomstart(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                floorplan.disable_label()
            }
            default_map_events_zoomend_moveend(floorplan,e=null){
                if(e===null){
                    e = floorplan
                    floorplan = this
                }
                setTimeout(function(){
                    $.each(floorplan.layers,function(index,value){
                        floorplan.set_font_size({layer:value})
                    })
                },500)
            }
            select_feature(layer_name,id){
                let floorplan = this
                floorplan.mode_disable()
                let layer = floorplan.get_feature(layer_name,id)
                if(layer){
                    setTimeout(function(){
                        floorplan.active_target = layer.layer
                        floorplan.add_corners({
                            l:floorplan.active_target,
                            pts:["tl","tr","br","bl"],
                            style:"small_box",
                        })
                    },500)
                }
            }
            add_feature(params){
                let floorplan = this
                if(floorplan.add_feature_time){
                    clearTimeout(floorplan.add_feature_time)
                    floorplan.add_feature_time = null
                }
                let warp_util = floorplan.warp_util
                let default_params = {
                    //Required Params
                    geometry:null,
                    name:"",
                    events:{},
                    class_name:null,
                    layer:"",
                    shape_type:"polygon",
                    transform:true,
                    legacy:false,
                    label:true,
                    extra:[],
                    style_category:null,
                    feature_options:null,
                    // edit:false,
                    // move:false,
                    // resize:false,
                    // rotate:false,
                    delete:true,
                    width:0,
                    height:0,
                    rotation:0,
                    area:0,
                    length:0,
                    radius:null,
                    sides:null,
                    start_angle:null,
                    end_angle:null,
                    overlaps:{},
                    order:null,
                    x:0,
                    y:0,
                    z:0,
                    elevation:0,
                    radius:0,
                    start_angle:0,
                    end_angle:0,
                    sides:0,
                    attributes_include_item:null,
                    attributes_exclude_item:null,
                    clean:true,
                    ignore_callback:false,
                    image:null,
                    //Legacy Params,
                    definition:null,
                    depth:0,
                    background_color:null,
                    stroke_color:null,
                    stroke_width:null,
                    background_color_opacity:null,
                    font_color:"#333333",
                    opacity:null,
                    factor:1,
                }
                params = {...default_params,...params}
                if(params.events === null ){
                    params.events = {}
                }
                if(params.attributes_include === null){
                    if(floorplan.params.attributes_include_item){
                        params.attributes_include_item = [...params.attributes_include_item,...floorplan.params.attributes_include_item]
                    }
                    if(floorplan.layers[params.layer]){
                        if(floorplan.layers[params.layer].attributes.data.attributes_include_item)[
                            params.attributes_include_item = [...params.attributes_include_item,...floorplan.layers[params.layer].attributes.data.attributes_include_item]
                        ]
                    }
                }
                if(params.attributes_exclude_item === null){
                    if(floorplan.params.attributes_exclude_item){
                        params.attributes_exclude_item = [...params.attributes_exclude_item,...floorplan.params.attributes_exclude_item]
                    }
                    if(floorplan.layers[params.layer]){
                        if(floorplan.layers[params.layer].attributes.data.attributes_exclude_item)[
                            params.attributes_exclude_item = [...params.attributes_exclude_item,...floorplan.layers[params.layer].attributes.data.attributes_exclude_item]
                        ]
                    }
                }
                switch(params.shape_type){
                    case "point":
                        if(!params.hasOwnProperty('move')){
                            params.move = true
                        }
                    break;
                    case "line":
                        if(!params.hasOwnProperty('move')){
                            params.move = true
                        }
                        if(!params.hasOwnProperty('edit')){
                            params.edit = true
                        }
                    break;
                    case "polygon":
                    case "evenpolygon":
                        if(!params.hasOwnProperty('move')){
                            params.move = true
                        }
                        if(!params.hasOwnProperty('edit')){
                            params.edit = true
                        }
                        if(!params.hasOwnProperty('rotate')){
                            params.rotate = true
                        }
                        if(!params.hasOwnProperty('resize')){
                            params.resize = true
                        }
                    break;
                    case "polycircle":
                        if(!params.hasOwnProperty('move')){
                            params.move = true
                        }
                        if(!params.hasOwnProperty('resize')){
                            params.resize = true
                        }
                    break;
                    case "clipcircle":
                        if(!params.hasOwnProperty('move')){
                            params.move = true
                        }
                    break;
                }
                if(params.order === null){
                    params.order = (floorplan.max_zindex + 1)
                }
                if(isNaN(params.rotation*1)){
                    params.rotation = 0
                }
                if(!(floorplan.layers.hasOwnProperty(params.layer))){
                    floorplan.layers[params.layer] = floorplan.make_layer({name:params.layer,shape:"polygon",delete:false,edit:true,view:true})
                }
                let default_style = {}
                switch(params.shape_type){
                    case "point":
                        default_style = floorplan.params.default_marker_options
                    break;
                    default:
                        default_style = floorplan.params.default_poly_options
                    break;
                }
                let evaluate_style_params = {
                    layer_name:params.layer,
                    id:params.id,
                    feature_options:params.feature_options,
                    style_category:params.style_category,
                    default_style:default_style,
                    data:params,
                }
                let ignore_evaluate_style_result = false
                if(params.hasOwnProperty('feature_options_override')){
                    if(params.feature_options_override){
                        evaluate_style_params.feature_options = params.feature_options_override
                        ignore_evaluate_style_result = true
                    }
                }
                params.feature_options = floorplan.evaluate_style(evaluate_style_params,ignore_evaluate_style_result)
                let geometry = []
                let x = parseFloat(params.x)
                let y = parseFloat(params.y)
                let w = parseFloat(params.width)/params.factor
                let d = parseFloat(params.depth)/params.factor
                let feature_layer = false
                if(params.geometry){
                    geometry = params.geometry
                }
                if(params.legacy){
                    if(params.geometry){
                        geometry = JSON.parse(atob(params.geometry))
                        if(geometry){
                            if(geometry.length>3){
                                if(geometry[0] == geometry[geometry.length-1]){
                                    geometry.pop()
                                }
                            }
                        }
                    }else{
                        geometry = [
                            [x,y],
                            [x+w,y],
                            [x+w,(y+d)],
                            [x,(y+d)],
                        ]
                    }
                    if((params.rotation % 360) != 0){
                        geometry = warp_util.rotate_shape({shape:geometry,angle:params.rotation*-1})
                    }
                    geometry = [geometry.map(swf_geom.swap_vertices)]
                }
                let geometry_check = (geometry);
                let feature = null
                let feature_L_type = null
                let feature_options = {...params.feature_options}
                let feature_warp_params = {
                    buffer:true,
                }
                if(geometry_check){
                    feature_layer = L.featureGroup()
                    if(params.shape_type == "point"){
                        feature_L_type = "Marker"
                        if(params.transform){
                            geometry = warp_util.apply_affine({xy:[geometry[1],geometry[0]],matrix:warp_util.affine})
                            geometry = [geometry[1],geometry[0]]
                        }
                        feature_warp_params.source = swf_geom.extrude_point([geometry[1],geometry[0]],floorplan.tolerance)
                    }else if(params.shape_type == "line"){
                        feature_L_type = "Polyline"
                        if(params.transform){
                            geometry = geometry.map(function(xy){
                                let n_xy = [xy[1],xy[0]]
                                n_xy = warp_util.apply_affine({xy:n_xy,matrix:warp_util.affine})
                                return [n_xy[1],n_xy[0]]
                            })
                        }
                        let shape_bounds = swf_geom.get_shape_bounds({
                            shape:geometry.map((xy)=>{return [xy[1],xy[0]]})
                        })
                        feature_warp_params.source = [
                            shape_bounds.tl,
                            shape_bounds.tr,
                            shape_bounds.br,
                            shape_bounds.bl,
                        ]
                    }else{
                        feature_L_type = "Polygon"
                        if(params.transform){
                            geometry = geometry.map(function(xys){
                                return warp_util.transform_shape({shape:xys.map(swf_geom.swap_vertices)}).map(swf_geom.swap_vertices)
                            })
                        }
                        if(params.clean){
                            feature_warp_params.source = [...swf_geom.clean({points:geometry[0].map(swf_geom.swap_vertices)})]
                        }else{
                            feature_warp_params.source = [...geometry[0].map(swf_geom.swap_vertices)]
                        }
                    }
                    feature_options = {
                        ...feature_options,
                        bubblingMouseEvents:false,
                        dragable:false,
                        allowEditing:false,
                        allowRemoval:false,
                        className:"",
                    }
                    if(params.class_name){
                        feature_options.className = params.class_name
                    }
                    feature_options.label = (params.label?1:0)
                    feature_options.className += " flp_item_"+params.layer
                    if(feature_L_type=="Polygon"){
                        let tmp_geom = []
                        $.each(geometry,function(k,v){
                            if(params.clean){
                                tmp_geom.push(swf_geom.clean({points:v}))
                            }else{
                                tmp_geom.push(v)
                            }
                        })
                        if(tmp_geom.length>0){
                            geometry = tmp_geom
                        }
                    }
                    feature = new L[feature_L_type](geometry,{
                        ...feature_options,
                        pane:floorplan.layers[params.layer].attributes.data.pane,
                    })
                    feature.must_have_attributes = ["name","id","layer","x","y","z","width","height","elevation","length","area","rotation","radius","start_angle","end_angle","shape_type","sides","feature_options","label","image","feature_options_override"]
                    feature.warp_util = new swf_geom(feature_warp_params)
                    let default_properties = {}
                    if(floorplan.layers.hasOwnProperty(params.layer)){
                        let ly = floorplan.layers[params.layer]
                        if(ly.attributes.data.hasOwnProperty('default_properties')){
                            default_properties = ly.attributes.data.default_properties
                        }
                    }
                    params = {...default_properties,...params}
                    feature.attributes = {data:params}
                    feature.attributes
                    feature.attributes.data.legacy = false
                    feature.attributes.data.transform = false
                    feature.attributes.data.geometry = JSON.parse(JSON.stringify(geometry))
                    feature_layer.addLayer(feature)
                    if(floorplan.active_mode=="measure"){
                        floorplan.layers.measure.addTo(floorplan.map)
                    }
                    if(params.label){
                        let label = null
                        if(params.feature_options.hasOwnProperty("label")){
                            if(params.feature_options.label==1){
                                label = floorplan.add_label(feature)
                                feature_layer.addLayer(label)
                            }
                        }else{
                            label = floorplan.add_label(feature)
                            feature_layer.addLayer(label)
                        }
                    }
                    if(params.extra){
                        $.each(params.extra,function(k,v){
                            let extra = null
                            if(floorplan.active_mode=="measure" && !(v.content)){
                                extra = floorplan.add_extra({...v,layer:feature,content:"Area = "+feature.warp_util.area.toFixed(2)})
                            }else{
                                extra = floorplan.add_extra({...v,layer:feature})
                            }
                            if(extra){
                                feature_layer.addLayer(extra)
                            }
                        })
                    }
                    if(floorplan.layers[params.layer]){
                        if(floorplan.layers[params.layer].attributes.data.events){
                            $.each(floorplan.layers[params.layer].attributes.data.events,function(ke,ve){
                                if(!(params.events.hasOwnProperty(ke))){
                                    params.events[ke] = ve
                                }
                            })
                        }
                    }
                    $.each(params.events,function(indexe,valuee){
                        let n_name = "default_item_events_"+(indexe.split(" ").join("_"))
                        if(swf_map[n_name]){
                            feature.on(indexe,function(e){
                                swf_map[n_name](floorplan,e)
                                valuee(e)
                            })
                        }else{
                            feature.on(indexe,function(e){
                                valuee(e)
                            })
                        }
                    })
                    $.each(swf_map.get_methods(),function(index,value){
                        if(value.match("default_item_events_")){
                            let n_name = value.replace("default_item_events_","").split("_").join(" ")
                            if(!params.events.hasOwnProperty(n_name)){
                                feature.on(String(n_name),function(e){
                                    swf_map[value](floorplan,e)
                                })
                            }
                        }
                    })
                    floorplan.layers[params.layer].addLayer(feature_layer)
                    floorplan.layers[params.layer].ids[params.id] = floorplan.layers[params.layer].getLayerId(feature_layer)
                    feature_layer.isVisible = floorplan.layers[params.layer].isVisible
                    if(params.order>floorplan.max_zindex){
                        floorplan.max_zindex = params.order
                    }
                    if(!params.ignore_callback){
                        floorplan.params.element.trigger("swf_floorplan:add_feature",[params.layer,params.id])
                    }
                }
                if(feature.attributes.data.image){
                    let ok_image = true
                    if(feature.attributes.data.image.name){
                        if(floorplan.base_image.hasOwnProperty(feature.attributes.data.image.name)){
                            ok_image = false
                        }
                    }
                    if(ok_image){
                        floorplan.process_feature_image({layer:feature,data:feature.attributes.data})
                    }
                }
                floorplan.add_feature_time = setTimeout(function(){
                    clearTimeout(floorplan.add_feature_time)
                    floorplan.add_feature_time = null
                    if(feature){
                        let bbox = feature.getBounds()
                        let padded_bbox = new L.latLngBounds([
                            {
                                lat:bbox.getNorth() + (floorplan.tolerance*0.1),
                                lng:bbox.getWest() - (floorplan.tolerance*0.1),
                            },
                            {
                                lat:bbox.getSouth() - (floorplan.tolerance*0.1),
                                lng:bbox.getEast() + (floorplan.tolerance*0.1),
                            },
                        ])
                        let layers = floorplan.search_in_bounds(padded_bbox,null,true)
                        $.each(layers,function(k,v){
                            floorplan.recalc_geometry(v)
                        })
                        // $.each(floorplan.layers,function(k,v){
                        //     v.eachLayer((l)=>{
                        //         floorplan.recalc_geometry(l.getLayers()[0])
                        //     })
                        // })
                    }
                    floorplan.params.element.trigger("swf_floorplan:idle")
                    if(floorplan.minimap){
                        floorplan.update_minimap()
                    }else{
                        floorplan.add_minimap()
                    }
                },1000)
                return feature_layer
            }
            populate_xy(){
                let floorplan = this
                floorplan.xys = {
                    xs:[],
                    ys:[],
                    ls:{},
                }
                $.each(floorplan.layers,function(kg,vg){
                    vg.eachLayer((vl)=>{
                        let vf = vl.getLayers()[0]
                        let vt = swf_map.get_shape_type(vf)
                        switch(vt.t){
                            case 'point':
                                if(!(floorplan.xys.xs.includes(vt.xys[0]))){
                                    floorplan.xys.xs.push(vt.xys[0])
                                }
                                if(!(floorplan.xys.ys.includes(vt.xys[1]))){
                                    floorplan.xys.ys.push(vt.xys[1])
                                }
                            break;
                            case 'line':
                                $.each(vt.xys,function(kpt,vpt){
                                    if(!(floorplan.xys.xs.includes(vpt[0]))){
                                        floorplan.xys.xs.push(vpt[0])
                                    }
                                    if(!(floorplan.xys.ys.includes(vpt[1]))){
                                        floorplan.xys.ys.push(vpt[1])
                                    }
                                })
                            break;
                            case 'polygon':
                                $.each(vt.xys,function(kr,vr){
                                    $.each(vr,function(kpt,vpt){
                                        if(!(floorplan.xys.xs.includes(vpt[0]))){
                                            floorplan.xys.xs.push(vpt[0])
                                        }
                                        if(!(floorplan.xys.ys.includes(vpt[1]))){
                                            floorplan.xys.ys.push(vpt[1])
                                        }
                                    })
                                })
                            break;
                        }
                    })
                })
            }
            get_feature(layer_name,id=null){
                let floorplan = this
                let result = false
                let l = null
                if(id===null){
                    l = layer_name
                    id = String(l.attributes.data.id)
                    layer_name = l.attributes.data.layer
                }
                if(floorplan.layers.hasOwnProperty(layer_name)){
                    let layer_id = floorplan.layers[layer_name].ids[String(id)]
                    let layer_main = floorplan.layers[layer_name].getLayer(layer_id)
                    if(layer_main){
                        result = {
                            layer:layer_main.getLayers()[0],
                            parent_layer:layer_main,
                            group:floorplan.layers[layer_name],
                            group_info:floorplan.layers[layer_name].attributes.data,
                            label:null,
                            measurement:null,
                            extra:[],
                        }
                        $.each(layer_main.getLayers(),function(k,v){
                            if(k>0){
                                if(v.attributes.hasOwnProperty("isLabel")){
                                    if(v.attributes.isLabel){
                                        result.label = v
                                    }
                                }
                                if(v.attributes.hasOwnProperty("isMeasurement")){
                                    if(v.attributes.isMeasurement){
                                        result.measurement = v
                                    }
                                }
                                if(v.attributes.hasOwnProperty("isExtra")){
                                    if(v.attributes.isExtra){
                                        result.extra.push(v)
                                    }
                                }
                            }
                        })
                    }
                }
                return result
            }
            hide_feature(feature){
                let floorplan = this
                let layer = floorplan.get_feature(feature)
                if(layer.parent_layer){
                    layer.parent_layer.isVisible = false
                    floorplan.hide_measurements()
                    if(layer.layer == floorplan.active_target){
                        floorplan.edit_disable()
                        floorplan.remove_corners()
                    }
                    floorplan.map.removeLayer(layer.parent_layer)
                }
            }
            show_feature(feature){
                let floorplan = this
                let layer = floorplan.get_feature(feature)
                if(layer.parent_layer){
                    layer.parent_layer.isVisible = true
                    floorplan.hide_measurements()
                    if(layer.layer == floorplan.active_target){
                        floorplan.edit_disable()
                        floorplan.remove_corners()
                    }
                    layer.parent_layer.addTo(floorplan.map)
                    floorplan.set_font_size_layer(layer.layer)
                }
            }
            enable_label(){
                let floorplan = this
                floorplan.params.element.find(".floorplan_item_label").parent().show()
            }
            disable_label(){
                let floorplan = this
                floorplan.params.element.find(".floorplan_item_label").parent().hide()
            }
            hide_label(l){
                let floorplan = this
                let layer = floorplan.get_feature(l)
                if(layer.label){
                    $(layer.label._icon).hide()
                }
            }
            show_label(l){
                let floorplan = this
                let layer = floorplan.get_feature(l)
                if(layer.label){
                    $(layer.label._icon).show()
                }
            }
            move_label(params={}){
                let floorplan = this
                let default_params = {
                    l:null,
                    d_lat:null,
                    d_lng:null,
                    point_address:null,
                }
                params = {...default_params,...params}
                let l = params.l
                if(l.attributes.data.feature_options.label){
                    let d_lat = params.d_lat
                    let d_lng = params.d_lng
                    let layer = floorplan.get_feature(l)
                    let nullify = true
                    if(d_lng === null && d_lat === null){
                        if(l.d_lat && l.d_lng){
                            if(!isNaN(l.d_lat*1) && !isNaN(l.d_lng*1)){
                                nullify = false
                                d_lat = l.d_lat
                                d_lng = l.d_lng
                            }
                        }
                    }
                    if(nullify){
                        d_lat = 0
                        d_lng = 0
                    }
                    let targets = [...layer.extra]
                    if(layer.label){
                        targets.push(layer.label)
                        $.each(targets,function(k,v){
                            $(v._icon).show()
                            let target_point = null
                            if(layer.layer.attributes.data.shape_type == "point"){
                                target_point = L.latLng(
                                    layer.layer.getLatLng().lat,
                                    layer.layer.getLatLng().lng,
                                )
                            }else{
                                target_point = L.latLng(
                                    layer.layer.getCenter().lat,
                                    layer.layer.getCenter().lng,
                                )
                            }
                            if(params.point_address === true){
                                if(v.attributes.hasOwnProperty("point_address")){
                                    if(v.attributes.point_address == "c"){
                                        if(layer.layer.attributes.data.shape_type == "point"){
                                            target_point = layer.layer.getLatLng()
                                        }else{
                                            target_point = L.latLng(layer.layer.getCenter())
                                        }
                                    }else{
                                        switch(layer.layer.attributes.data.shape_type){
                                            case "polygon":
                                            case "evenpolygon":
                                            case "polycircle":
                                            case "clipcircle":
                                                let ok_go_a = false
                                                if(layer.label.attributes.point_address=="c"){
                                                    target_point = layer.layer.warp_util.target_bounds["c"]
                                                    ok_go_a = true
                                                }else{
                                                    if((layer.label.attributes.point_address instanceof Array)){
                                                        if(layer.label.attributes.point_address.length>0){
                                                            ok_go_a = true
                                                            if(layer.label.attributes.point_address.length == 1){
                                                                target_point = layer.layer.warp_util.target[layer.label.attributes.point_address[0]]
                                                            }else{
                                                                target_point = swf_geom.calc_centroid(layer.layer.warp_util.target[layer.label.attributes.point_address[0]],layer.layer.warp_util.target[layer.label.attributes.point_address[1]])
                                                            }
                                                        }
                                                    }
                                                }
                                                if(ok_go_a){
                                                    target_point = L.latLng({lat:target_point[1],lng:target_point[0]})
                                                }
                                            break;
                                            case "line":
                                                target_point = layer.layer.getCenter()
                                            break;
                                            case "point":
                                                target_point = layer.layer.getLatLng()
                                            break;
                                        }
                                    }
                                }
                            }else{
                                if(!isNaN(params.point_address*1)){
                                    params.point_address = (params.point_address*1)
                                    switch(layer.layer.attributes.data.shape_type){
                                        case "polygon":
                                        case "evenpolygon":
                                        case "polycircle":
                                        case "clipcircle":
                                            let ok_go_b = false
                                            if(params.point_address=="c"){
                                                target_point = layer.layer.warp_util.target_bounds["c"]
                                                ok_go_b = true
                                            }else{
                                                if((params.point_address instanceof Array)){
                                                    if(params.point_address.length>0){
                                                        ok_go_b = true
                                                        if(params.point_address.length == 1){
                                                            target_point = layer.layer.warp_util.target[params.point_address[0]]
                                                        }else{
                                                            target_point = swf_geom.calc_centroid(layer.layer.warp_util.target[params.point_address[0]],layer.layer.warp_util.target[params.point_address[1]])
                                                        }
                                                    }
                                                }
                                            }
                                            if(ok_go_b){
                                                target_point = L.latLng({lat:target_point[1],lng:target_point[0]})
                                            }
                                        break;
                                        case "line":
                                            target_point = layer.layer.getCenter()
                                        break;
                                        case "point":
                                            target_point = layer.layer.getLatLng()
                                        break;
                                    }
                                }
                            }
                            let label_xy = [
                                target_point.lat + d_lat,
                                target_point.lng + d_lng,
                            ]
                            v.setLatLng(label_xy)
                        })
                    }
                }
            }
            rotate_label(params){
                let floorplan = this
                let default_params = {
                    l:null,
                    angle:0,
                }
                params = {...default_params,...params}
                let layer = floorplan.get_feature(params.l)
                if(params.l.attributes.data.feature_options.label){
                    if(layer.label){
                        floorplan.move_label({l:params.l,point_address:true})
                        let point_style = floorplan.calc_extra_position(params.l,params.l.attributes.data.feature_options.label_position,params.l.attributes.data.feature_options.label_rotation)
                        layer.label.setLatLng(point_style.xy)
                        $(layer.label._icon).find(".floorplan_item_label").css({
                            "justify-content":point_style.pos_x,
                            "align-item":point_style.pos_y,
                            "transform":`rotate(${point_style.rotation}deg)`,
                        })
                        $(layer.label._icon).find(".floorplan_item_label").children().eq(0).attr("style",point_style.style)
                        $(layer.label._icon).find(".floorplan_item_label").children().eq(0).css({
                            "white-space":"nowrap",
                            "pointer-events":"none",
                            "color":params.l.attributes.data.feature_options.label_color,
                        })
                    }
                }
            }
            calc_distance_px(latlng1, latlng2) {
                let floorplan = this
                let point1 = floorplan.map.latLngToContainerPoint(latlng1);
                let point2 = floorplan.map.latLngToContainerPoint(latlng2);
                let distance = Math.sqrt(
                    Math.pow(point2.x - point1.x, 2) + Math.pow(point2.y - point1.y, 2)
                );
                return distance;
            }
            add_measurements(l){
                let floorplan = this
                let latlngs = []
                switch(l.pm._shape){
                    case "Polygon":
                        latlngs = l.getLatLngs()[0]
                        latlngs.push(latlngs[0])
                    break;
                    case "Line":
                        latlngs = l.getLatLngs()
                    break;
                    case "Circle":
                        latlngs = [{...l.getLatLng()}]
                        latlngs.push(L.latLng({lat:latlngs[0].lat,lng:latlngs[0].lng+l._mRadius}))
                    break;
                }
                if(latlngs.length>=2){
                    let measurements = floorplan.prep_measurements(latlngs)
                    if(floorplan.get_feature(l)){
                        let item = floorplan.get_feature(l)
                        if(item.measurement){
                            floorplan.map.removeLayer(item.measurement)
                        }
                        item.parent_layer.addLayer(measurements)
                    }else{
                        if(floorplan.draw_measurements){
                            floorplan.map.removeLayer(floorplan.draw_measurements)
                        }
                        floorplan.draw_measurements = measurements
                        floorplan.draw_measurements.addTo(floorplan.map)
                    }
                }
            }
            update_measurements(latlngs,measurements){
                let floorplan = this
                let result = false;
                if(latlngs.length>=2){
                    if(latlngs.length-1 == measurements.getLayers().length){
                        let ok_flag = null
                        $.each(latlngs,function(k,v){
                            if(k>0){
                                if(ok_flag === null){
                                   ok_flag = true 
                                }
                                let ok_go = false
                                let k0 = latlngs[k-1]
                                let k1 = v
                                let n_pt = swf_geom.calc_centroid([[k0.lng,k0.lat],[k1.lng,k1.lat]])
                                let d = swf_geom.calc_distance([[k0.lng,k0.lat],[k1.lng,k1.lat]])
                                measurements.getLayers()[k-1].setLatLng({lat:n_pt[1],lng:n_pt[0]})
                                let label = $(measurements.getLayers()[k-1]._icon).find(".marker-measurement-label")
                                if(label.length>0){
                                    label.html(d == Math.round(d)?d:d.toFixed(2))
                                    ok_go = true
                                }
                                ok_flag = ok_flag && ok_go
                            }
                        })
                        result = ok_flag
                    }else{
                        result = floorplan.prep_measurements(latlngs)
                    }
                }
                return result
            }
            prep_measurements(latlngs){
                let floorplan = this
                let result = L.layerGroup()
                result.attributes = {
                    isMeasurement:true
                }
                $.each(latlngs,function(k,v){
                    if(k>0){
                        let k0 = latlngs[k-1]
                        let k1 = v
                        let n_pt = swf_geom.calc_centroid([[k0.lng,k0.lat],[k1.lng,k1.lat]])
                        let d = swf_geom.calc_distance([[k0.lng,k0.lat],[k1.lng,k1.lat]])
                        let pt = new L.Marker({lat:n_pt[1],lng:n_pt[0]}, {
                            draggable: false,
                            icon: L.divIcon({ 
                                className: 'marker-measurement-container',
                                html:`<div class="marker-measurement-label" style="
                                    pointer-events:none;
                                    line-height:1;
                                    display:flex;
                                    justify-content:center;
                                    align-items:center;
                                    outline: 0;
                                    transition: opacity ease .3s;
                                    width:100%!important;
                                    height:100%!important;
                                    overflow:visible;
                                ">
                                ${d == Math.round(d)?d:d.toFixed(2)}
                                </div>`
                            }),
                        })
                        if(d>0){
                            result.addLayer(pt)
                        }
                    }
                })
                return result
            }
            scale_xy(move=false){
                let floorplan = this
                let moved_corners = []
                if(floorplan.active_corner_target){
                    switch(floorplan.active_corner_type){
                        case "tl":
                            moved_corners = {x:["tl","bl","ml"],y:["tl","tc","tr"],calcy:{"ml":["tl","bl"],"mr":["tr","br"]},calcx:{"tc":["tl","tr"],"bc":["bl","br"]}}
                        break;
                        case "tr":
                            moved_corners = {x:["tr","br","mr"],y:["tl","tc","tr"],calcy:{"ml":["tl","bl"],"mr":["tr","br"]},calcx:{"tc":["tl","tr"],"bc":["bl","br"]}}
                        break;
                        case "br":
                            moved_corners = {x:["br","tr","mr"],y:["br","bl","bc"],calcy:{"ml":["tl","bl"],"mr":["tr","br"]},calcx:{"tc":["tl","tr"],"bc":["bl","br"]}}
                        break;
                        case "bl":
                            moved_corners = {x:["bl","tl","ml"],y:["bl","bc","br"],calcy:{"ml":["tl","bl"],"mr":["tr","br"]},calcx:{"tc":["tl","tr"],"bc":["bl","br"]}}
                        break;
                        case "tc":
                            moved_corners = {y:["tl","tc","tr"],calcy:{"ml":["tl","bl"],"mr":["tr","br"]}}
                        break;
                        case "mr":
                            moved_corners = {x:["tr","mr","br"],calcx:{"tc":["tl","tr"],"bc":["bl","br"]}}
                        break;
                        case "bc":
                            moved_corners = {y:["bl","bc","br"],calcy:{"ml":["tl","bl"],"mr":["tr","br"]}}
                        break;
                        case "ml":
                            moved_corners = {x:["tl","ml","bl"],calcx:{"tc":["tl","tr"],"bc":["bl","br"]}}
                        break;
                    }
                    moved_corners = {
                        ...{
                            x:[],
                            y:[],
                            calcx:{},
                            calcy:{},
                        },
                        ...moved_corners
                    }
                    $.each(moved_corners.x,function(k,v){
                        if(v!=floorplan.active_corner_type){
                            if(floorplan.corners[v]){
                                let n_latlng = floorplan.corners[v].getLatLng()
                                n_latlng = {
                                    lat:floorplan.corners[v].getLatLng().lat,
                                    lng:floorplan.active_corner_target.getLatLng().lng,
                                }
                                floorplan.corners[v].setLatLng(n_latlng)
                            }
                        }
                    })
                    $.each(moved_corners.y,function(k,v){
                        if(v!=floorplan.active_corner_type){
                            if(floorplan.corners[v]){
                                let n_latlng = floorplan.corners[v].getLatLng()
                                n_latlng = {
                                    lat:floorplan.active_corner_target.getLatLng().lat,
                                    lng:floorplan.corners[v].getLatLng().lng,
                                }
                                floorplan.corners[v].setLatLng(n_latlng)
                            }
                        }
                    })
                    $.each(moved_corners.calcx,function(k,v){
                        if(floorplan.corners[k]){
                            let target = floorplan.corners[k]
                            let pt1 = floorplan.corners[v[0]].getLatLng()
                            let pt2 = floorplan.corners[v[1]].getLatLng()
                            let centroid = swf_geom.calc_centroid([[pt1.lng,pt1.lat],[pt2.lng,pt2.lat]]);
                            let n_latlng = {lat:target.getLatLng().lat,lng:centroid[0]}
                            target.setLatLng(n_latlng)
                        }
                    })
                    $.each(moved_corners.calcy,function(k,v){
                        if(floorplan.corners[k]){
                            let target = floorplan.corners[k]
                            let pt1 = floorplan.corners[v[0]].getLatLng()
                            let pt2 = floorplan.corners[v[1]].getLatLng()
                            let centroid = swf_geom.calc_centroid([[pt1.lng,pt1.lat],[pt2.lng,pt2.lat]]);
                            let n_latlng = {lat:centroid[1],lng:target.getLatLng().lng}
                            target.setLatLng(n_latlng)
                        }
                    })
                }
            }
            set_font_size_init(xc=0){
                let floorplan = this
                if(xc<11){
                    let iterate_go = true
                    let c = 0
                    $.each(floorplan.layers,function(k,v){
                        c += v.getLayers().length
                    })
                    if(c){
                        if(c>0 && $(".floorplan_item_label").length>=c){
                            if(floorplan.map){
                                if(typeof floorplan.map._getMapPanePos=="function"){
                                    try{
                                        iterate_go = false
                                        $.each(floorplan.layers,function(index,value){
                                            if(value.attributes.data.set_font_size){
                                                floorplan.set_font_size({layer:value})
                                            }
                                        })
                                    }catch(error){}
                                }
                            }
                        }
                    }
                    if(iterate_go){
                        setTimeout(function(){
                            floorplan.set_font_size_init(xc)
                        },100)
                    }
                }
            }
            set_font_size(params){
                let floorplan = this
                let default_params = {
                    layer:null,
                    zoom_level:floorplan.map.getZoom(),
                    font_size_array:floorplan.font_sizes,
                }
                params = {...default_params,...params}
                let ok_go = false
                if(params.layer){
                    if(params.layer.getLayers){
                        ok_go = true
                    }
                }
                if(ok_go){
                    if(params.layer.attributes.data.set_font_size){
                        params.layer.getLayers().forEach(function(layer){
                            floorplan.set_font_size_layer(layer.getLayers()[0])
                        })
                    }
                }
            }
            set_font_size_layer(feature){
                let floorplan = this
                let ll = floorplan.get_feature(feature)
                if(ll.layer.attributes.data.label){
                    let label = ll.label
                    if(label){
                        let fs = (Math.round(floorplan.font_sizes[String(Math.round(floorplan.map.getZoom()))]*100)/100).toFixed(2)
                        let feature_layer = ll.parent_layer
                        let s = floorplan.calc_distance_px(ll.layer.warp_util.target_bounds.tl,ll.layer.warp_util.target_bounds.br) * 0.7
                        let css_object = {
                            "width":`${s}px`,
                            "max-width":`${s}px`,
                            "height":`unset`,
                            "opacity":1,
                            "font-size":`${fs}px`,
                            "overflow":"hidden",
                            "text-overflow":"ellipsis",
                        }
                        if($(label._icon).children().eq(0).children().attr("data-margins_data")){
                            let margins = null
                            let margin_flag = null;
                            margins = $(label._icon).children().eq(0).children().attr("data-margins_data").split(",")
                            $.each(margins,function(k,v){
                                if(margin_flag === null){
                                    margin_flag = true
                                }
                                margin_flag = margin_flag || (v>0)
                                if(v>0){
                                    margins[k] = `${fs}px`
                                }
                                // margins[k] = ((fs/2)*v)+"px"
                            })
                            if(margin_flag){
                                $(label._icon).children().eq(0).children().css({
                                    "margin":margins.join(' '),
                                })
                            }
                        }
                        $(label._icon).children().eq(0).children().css({
                            "overflow":"hidden",
                            "text-overflow":"ellipsis",
                        })
                        $(label._icon).children().css(css_object)
                        $(label._icon).css({
                            "width":`${fs}px`,
                            "height":`${fs}px`,
                            "margin-left":`-${fs/2}px`,
                            "margin-top":`-${fs/2}px`,
                        })
                        floorplan.show_label(feature)
                    }
                }
            }
            calc_extra_position(layer,label_position,label_rotation){
                let floorplan = this
                let is_polygon = true
                let point_style = {
                    pos_x:"center",
                    pos_y:"center",
                    xy:false,
                    style:"",
                    address:"c",
                    rotation:0,
                }
                switch(layer.attributes.data.shape_type){
                    case "point":
                        is_polygon = false;
                        point_style.xy = layer.getLatLng()
                    break;
                    case "line":
                        is_polygon = false;
                        let c = swf_geom.calc_centroid(layer.getLatLngs().map( (xy)=>{ return ([xy.lat,xy.lng]) } ))
                        point_style.xy = L.latLng(c[0],c[1])
                    break;
                    case "polygon":
                    case "evenpolygon":
                    case "polycircle":
                    case "clipcircle":
                        point_style.xy = swf_map.warp_util.swap_vertices(layer.warp_util.target_bounds.c)
                    break;
                }
                let margins_data = [0,0,0,0]
                let fs = (Math.round(floorplan.font_sizes[String(floorplan.map.getZoom())]*100)/100).toFixed(2)
                if(is_polygon){
                    let point_address_array = ["","c"]
                    let margins = ["0","0","0","0"]
                    if(label_position.match(/top/i)){
                        point_address_array[0] = "t"
                    }
                    if(label_position.match(/bottom/i)){
                        point_address_array[0] = "b"
                    }
                    if(label_position.match(/left/i)){
                        point_address_array[1] = "l"
                        point_style.pos_x = "start"
                        margins[3] = `${fs}px`
                        margins_data[3] = 1
                    }
                    if(label_position.match(/right/i)){
                        point_address_array[1] = "r"
                        point_style.pos_x = "end"
                        margins[1] = `${fs}px`
                        margins_data[1] = 1
                    }
                    if(label_position.match(/middle/i)){
                        point_address_array[0] = "m"
                        point_style.pos_x = "center"
                        margins[1] = "0"
                        margins[3] = "0"
                        margins_data[1] = 0
                        margins_data[3] = 0
                    }
                    if(label_position.match(/center/i)){
                        point_address_array[1] = "c"
                    }
                    if(label_position.match(/center/i) && label_position.match(/middle/i)){
                        point_address_array = ["","c"]
                    }
                    point_style.address = point_address_array.join("")
                    let index_points = []
                    $.each(layer.warp_util.target,function(k,v){
                        index_points.push(JSON.stringify(v))
                    })
                    let closest = layer.warp_util.closest(layer.warp_util.target_bounds[point_style.address],layer.warp_util.target)
                    let ptsxy0 = -1
                    let ptsxy1 = -1
                    if(point_style.address != "c"){
                        let ok_c = true
                        if(closest.length>0){
                            ok_c = false
                            let ptsxy0 = index_points.indexOf(JSON.stringify(closest[0]))
                            let ptsxy1 = null
                            let ptsxy_before = null
                            let ptsxy_after = null
                            if(ptsxy0+1 < layer.warp_util.target.length){
                                ptsxy_after = (ptsxy0+1)
                            }else{
                                ptsxy_after = 0
                            }
                            if(ptsxy0-1 >= 0){
                                ptsxy_before = (ptsxy0-1)
                            }else{
                                ptsxy_before = (layer.warp_util.target.length-1)
                            }
                            ptsxy1 = ptsxy_after
                            point_style.xy = [layer.warp_util.target[ptsxy0][0],layer.warp_util.target[ptsxy0][1]]
                            point_style.rotation = swf_geom.calc_bearing([layer.warp_util.target[ptsxy0],layer.warp_util.target[ptsxy1]])
                            if(point_style.address == "tl"){
                                margins[0] = `${fs}px`
                                margins_data[0] = 1
                            }
                            if(point_style.address == "tc"){
                                margins[0] = `${fs}px`
                                margins_data[0] = 1
                            }
                            if(point_style.address == "tr"){
                                point_style.rotation = point_style.rotation - 90
                                point_style.pos_x = "end"
                                margins[0] = `${fs}px`
                                margins[1] = `${fs}px`
                                margins_data[0] = 1
                                margins_data[1] = 1
                            }
                            if(point_style.address == "mr"){
                                point_style.rotation = point_style.rotation - 90
                                point_style.pos_x = "end"
                                margins[1] = `${fs}px`
                                margins_data[1] = 1
                            }
                            if(point_style.address == "br"){
                                point_style.rotation = point_style.rotation - 180
                                margins[2] = `${fs}px`
                                margins_data[2] = 1
                            }
                            if(point_style.address == "bc"){
                                point_style.rotation = point_style.rotation - 180
                                margins[2] = `${fs}px`
                                margins_data[2] = 1
                            }
                            if(point_style.address == "bl"){
                                point_style.rotation = point_style.rotation - 270
                                margins[2] = `${fs}px`
                                margins_data[2] = 1
                            }
                            if(point_style.address == "ml"){
                                point_style.pos_x = "start"
                                margins[3] = `${fs}px`
                                margins_data[3] = 1
                            }
                            if(closest.length>1){
                                if(["tc","bc","mr"].includes(point_style.address)){
                                    point_style.xy = swf_geom.calc_centroid([layer.warp_util.target[ptsxy0],layer.warp_util.target[ptsxy1]])
                                }
                                if(point_style.address == "ml"){
                                    point_style.xy = swf_geom.calc_centroid([layer.warp_util.target[ptsxy0],layer.warp_util.target[ptsxy_before]])
                                    point_style.rotation = 0
                                }
                            }else{
                                if(["tc","bc","mr","ml"].includes(point_style.address)){
                                    point_style.rotation = 0
                                }
                            }
                            point_style.address = [ptsxy0]
                            point_style.xy = [point_style.xy[1],point_style.xy[0]]
                        }
                        if(ok_c){
                            point_style.address = "c" 
                            point_style.pos_y = "center"
                            point_style.pos_x = "center"
                            margins = ["0","0","0","0"]
                            margins_data = [0,0,0,0]
                        }
                    }else{
                        point_style.xy = swf_geom.swap_vertices(layer.warp_util.target_bounds["c"])
                    }
                    if(label_rotation!=0){
                        point_style.style += `transform:rotate(${label_rotation}deg);`
                    }
                    point_style.style += `margin:${margins.join(" ")};`
                }else{
                    let transform_translate = ["0%","0%"]
                    if(label_position.match(/top/i)){
                        transform_translate[1] = ["-100%"]
                    }
                    if(label_position.match(/bottom/i)){
                        transform_translate[1] = ["100%"]
                    }
                    if(label_position.match(/left/i)){
                        transform_translate[0] = ["-14px"]
                        point_style.pos_x = "end"
                    }
                    if(label_position.match(/right/i)){
                        transform_translate[0] = ["14px"]
                        point_style.pos_x = "start"
                    }
                    if(label_position.match(/middle/i)){
                        transform_translate[1] = ["0%"]
                    }
                    if(label_position.match(/center/i)){
                        transform_translate[0] = ["0%"]
                        point_style.pos_x = "center"
                    }
                    point_style.address = "c"
                    if(label_rotation>0){
                        label_rotation = `rotate(${label_rotation}deg)`
                    }else{
                        label_rotation = ""
                    }
                    point_style.style += `transform:translate(${transform_translate[0]}, ${transform_translate[1]})${label_rotation};`
                }
                point_style.margins_data = margins_data
                return point_style
            }
            add_extra(params){
                let floorplan = this
                let default_params = {
                    layer:null,
                    content:"",
                }
                params = {...default_params,...params}
                let layer = params.layer
                let options = {}
                let point_style = floorplan.calc_extra_position(layer,"middle center",0)
                let t = floorplan.get_shape_type(layer)
                switch(t.t){
                    case "point":
                        point_style.xy = {...t.latlngs}
                    break;
                    case "line":
                        point_style.xy = swf_geom.calc_centroid([...t.xys])
                        point_style.xy = {lat:point_style.xy[1],lng:point_style.xy[0]}
                    break;
                    case "polygon":
                        point_style.xy = swf_geom.calc_centroid([...t.xys[0]])
                        point_style.xy = {lat:point_style.xy[1],lng:point_style.xy[0]}
                    break;
                }
                let extra = new L.Marker(point_style.xy, {
                    ...options,
                    icon: L.divIcon({
                        className: `floorplan_item_icon_container floorplan_item_extra_container`,
                        html: `<div class="floorplan_item_icon floorplan_item_extra" style="width:12px;height:12px;pointer-events:none;opacity:1;display:flex;justify-content:${point_style.pos_x};align-items:${point_style.pos_y};transform:rotate(${point_style.rotation}deg);"><div class="floorplan_item_icon_text floorplan_item_extra_text" style="pointer-events:none;white-space:nowrap;color:${layer.attributes.data.font_color};${point_style.style}">${params.content}</div></div>`,
                    }),
                    bubblingMouseEvents:false,
                    dragable:false,
                    allowEditing:false,
                    allowRemoval:false,
                    interactive:false,
                });
                extra.attributes = {...layer.attributes,isExtra:true,point_address:point_style.address}
                return extra
            }
            add_label(layer){
                let floorplan = this
                let label_position = "top left"
                let label_color = "#333333"
                let label_rotation = 0
                let options = {}
                if(layer.attributes.data.feature_options.hasOwnProperty("label_position")){
                    label_position = layer.attributes.data.feature_options.label_position
                }
                if(layer.attributes.data.feature_options.hasOwnProperty("label_color")){
                    label_color = layer.attributes.data.feature_options.label_color
                }
                if(layer.attributes.data.feature_options.hasOwnProperty("label_rotation")){
                    label_rotation = layer.attributes.data.feature_options.label_rotation
                }
                let point_style = floorplan.calc_extra_position(layer,label_position,label_rotation)
                let label = new L.Marker(point_style.xy, {
                    ...options,
                    icon: L.divIcon({
                        className: `floorplan_item_label_container floorplan_item_extra_container`,
                        html: `<div class="floorplan_item_label floorplan_item_extra" style="width:12px;height:12px;font-size:0;pointer-events:none;opacity:0;display:flex;justify-content:${point_style.pos_x};align-items:${point_style.pos_y};transform:rotate(${point_style.rotation}deg);"><div data-margins_data="${point_style.margins_data.join(',')}"  class="floorplan_item_label_text floorplan_item_extra_text" style="white-space:nowrap;pointer-events:none;color:${label_color};${point_style.style}">${layer.attributes.data.name}</div></div>`,
                    }),
                    bubblingMouseEvents:false,
                    dragable:false,
                    allowEditing:false,
                    allowRemoval:false,
                    interactive:false,
                });
                label.attributes = {...layer.attributes,isLabel:true,point_address:point_style.address}
                return label
            }
            transform_image(params){
                let floorplan = this
                let default_params = {
                    image:"",
                    rotation:0,
                    width:0,
                    height:0,
                    callback:null,
                    resize:1,
                    target:null,
                }
                params = {...default_params,...params}
                let canvas = document.createElement("canvas");
                canvas.id="tszx"
                let ctx = canvas.getContext("2d");
                let image = new Image();
                image.src = params.image;
                let source_geom = null
                let target_geom = null
                image.onload = function() {
                    canvas.width = Math.ceil(params.width)
                    canvas.height = Math.ceil(params.height)
                    let factor = (image.width/params.width)*params.resize
                    let calculated_width = swf_geom.calc_rotated_width(params.width,params.height,params.rotation)
                    let calculated_height = swf_geom.calc_rotated_height(params.width,params.height,params.rotation)
                    canvas.width = calculated_width*factor
                    canvas.height = calculated_height*factor
                    source_geom = [
                        [0,0],
                        [params.width,0],
                        [params.width,params.height],
                        [0,params.height]
                    ]
                    if(params.target){
                        target_geom = [...params.target]
                    }else{
                        target_geom = [...source_geom]
                    }
                    let image_warp_util = new swf_geom({
                        source:source_geom,
                        target:target_geom,
                        buffer:true,
                    })
                    image_warp_util.rotate_shape({shape:"source",angle:(360 - params.rotation),pivot:[0,0],buffer:true})
                    let image_bounds = image_warp_util.get_shape_bounds({shape:"target"})
                    ctx.translate((image_warp_util.target_bounds.min[0]*-1)*factor,(image_warp_util.target_bounds.min[1]*-1)*factor)
                    ctx.rotate(params.rotation * (Math.PI / 180) );
                    ctx.drawImage(image, 0, 0, image.width, image.height, 0,0,params.width*factor,params.height*factor);
                    if(typeof params.callback == 'function'){
                        let result = false
                        if(canvas.toDataURL()){
                            result = {
                                image:canvas.toDataURL(),
                                warp_util:image_warp_util,
                            }
                            params.callback(result)
                        }
                    }
                };
            }
            debug_point(xy,options={}){
                let floorplan = this
                if(!floorplan.debug_target){
                    floorplan.debug_target = []
                }
                try{
                    let debug_target = new L.Marker(xy,options)
                    debug_target.addTo(floorplan.map)
                    floorplan.debug_target.push(debug_target)
                }catch(err){}
            }
            debug_shape(xys,options={}){
                let floorplan = this
                if(!floorplan.debug_target){
                    floorplan.debug_target = []
                }
                try{
                }catch(err){}
                if(xys.length > 1){
                    xys = [xys]
                }
                let debug_target = new L.Polygon(xys,options)
                debug_target.addTo(floorplan.map)
                floorplan.debug_target.push(debug_target)
            }
            show_measurements(feature=null){
                let floorplan = this
                let l = false
                if(feature){
                    l = floorplan.get_feature(feature)
                }
                if(floorplan.active_target){
                    l = floorplan.get_feature(floorplan.active_target)
                }
                if(l){
                    if(l.measurement){
                        if(!(floorplan.map.hasLayer(l.measurement))){
                            floorplan.add_measurements(l.layer)
                        }
                    }else{
                        floorplan.add_measurements(l.layer)
                    }
                }
            }
            hide_measurements(feature=null){
                let floorplan = this
                let l = false
                if(feature){
                    l = floorplan.get_feature(feature)
                }
                if(floorplan.active_target){
                    l = floorplan.get_feature(floorplan.active_target)
                }
                if(l){
                    if(l.measurement){
                        floorplan.map.removeLayer(l.measurement)
                    }
                }
            }
            calc_overlaps(layer,with_neighbors=true){
                let floorplan = this
                let shapes = floorplan.get_shape_type(layer)
                let other_shapes = {}
                switch(shapes.t){
                    case "point":
                        other_shapes = floorplan.search_feature({xy:shapes.xys})
                    break;
                    case "line":
                        other_shapes = floorplan.search_in_bounds(layer.getBounds())
                    break;
                    case "polygon":
                        other_shapes = floorplan.search_in_bounds(layer.getBounds())
                    break;
                }
                if(layer.attributes.data.overlaps && with_neighbors){
                    $.each(layer.attributes.data.overlaps,function(k,v){
                        $.each(v,function(ky,vl){
                            let o_l = floorplan.get_feature(k,vl)
                            if(o_l){
                                o_l = o_l.layer
                                if(o_l.attributes.data.overlaps.hasOwnProperty(layer.attributes.data.layer)){
                                    let m_o_l_address = o_l.attributes.data.overlaps[layer.attributes.data.layer].indexOf(layer.attributes.data.id)
                                    if(m_o_l_address>-1){
                                        o_l.attributes.data.overlaps[layer.attributes.data.layer].splice(m_o_l_address)
                                    }
                                    if(o_l.attributes.data.overlaps[layer.attributes.data.layer].length == 0){
                                        delete o_l.attributes.data.overlaps[layer.attributes.data.layer]
                                    }
                                }
                            }
                        })
                    })
                }
                layer.attributes.data.overlaps = {}
                $.each(other_shapes,function(k,v){
                    if(!(k == layer.attributes.data.layer+"_"+layer.attributes.data.id)){
                        if(floorplan.is_intersect(layer,v)){
                            if(!layer.attributes.data.overlaps.hasOwnProperty(v.attributes.data.layer)){
                                layer.attributes.data.overlaps[v.attributes.data.layer] = []
                            }
                            if(!layer.attributes.data.overlaps[v.attributes.data.layer].includes(v.attributes.data.id)){
                                layer.attributes.data.overlaps[v.attributes.data.layer].push(v.attributes.data.id)
                            }
                        }
                        if(with_neighbors){
                            floorplan.calc_overlaps(v,false)
                        }
                    }
                })
            }
            recalc_geometry(layer){
                let floorplan = this
                floorplan.idle = false
                if(floorplan.idle_timer){
                    clearTimeout(floorplan.idle_timer)
                    floorplan.idle_timer = null
                }
                floorplan.idle_timer = setTimeout(function(){
                    clearTimeout(floorplan.idle_timer)
                    floorplan.idle_timer = null
                    floorplan.idle = true
                },1000)
                let shapes = floorplan.get_shape_type(layer)
                switch(shapes.t){
                    case "point":
                        layer.warp_util.target = shapes.bb
                    break;
                    case "line":
                        layer.warp_util.target = shapes.bb
                    break;
                    case "polygon":
                        if(layer.attributes.data.clean){
                            layer.warp_util.target = swf_geom.clean({points:shapes.xys[0]})
                        }else{
                            layer.warp_util.target = shapes.xys[0]
                        }
                    break;
                }
                layer.warp_util.source = layer.warp_util.target
                layer.warp_util.calc_affine("source","target")
                layer.warp_util.recalc_info()
                let other_shapes = {}
                switch(shapes.t){
                    case "point":
                        layer.attributes.data.width = 0
                        layer.attributes.data.height = 0
                        layer.attributes.data.length = 0
                        layer.attributes.data.area = 0
                        layer.attributes.data.geometry = [shapes.xys[1],shapes.xys[0]]
                        layer.attributes.data.x = shapes.xys[1]
                        layer.attributes.data.y = shapes.xys[0]
                        other_shapes = floorplan.search_feature({xy:shapes.xys})
                    break;
                    case "line":
                        layer.attributes.data.width = layer.warp_util.width
                        layer.attributes.data.height = layer.warp_util.height
                        layer.attributes.data.length = swf_geom.calc_distance(shapes.xys)
                        layer.attributes.data.area = swf_geom.calc_area(shapes.xys)
                        layer.attributes.data.geometry = shapes.xys.map((xy)=>{return[xy[1],xy[0]]})
                        layer.attributes.data.x = shapes.bb[0][0]
                        layer.attributes.data.y = shapes.bb[0][1]
                        layer.attributes.data.sides = shapes.xys.length
                        other_shapes = floorplan.search_in_bounds(layer.getBounds())
                    break;
                    case "polygon":
                        // Default (axis-aligned bbox) values as fallback
                        layer.attributes.data.width = layer.warp_util.width
                        layer.attributes.data.height = layer.warp_util.height
                        layer.attributes.data.area = 0
                        layer.attributes.data.length = 0
                        layer.attributes.data.sides = 0
                        $.each(shapes.xys,function(k,v){
                            layer.attributes.data.length += swf_geom.calc_distance(v)
                            layer.attributes.data.area += swf_geom.calc_area(v)
                            layer.attributes.data.sides += v.length
                        })
                        layer.attributes.data.geometry = shapes.xys.map( (ring)=>{ return ring.map((xy)=>{return[xy[1],xy[0]]}) } )

                        // Default position = axis-aligned bbox top-left (fallback)
                        layer.attributes.data.x = shapes.bb[0][0]
                        layer.attributes.data.y = shapes.bb[0][1]

                        // --- Rotation-compensated dimensions / placement ---
                        // Keep feature properties aligned with Item Details:
                        // - width/height stay constant when rotating (measured along the item's own axes)
                        // - x/y remain stable (top-left of the unrotated bounding box), so booth placement doesn't jump
                        try{
                            let rot = 0
                            if(layer.attributes && layer.attributes.data && !isNaN(layer.attributes.data.rotation*1)){
                                rot = (layer.attributes.data.rotation*1)
                            }

                            // flatten all rings (outer + holes) into [lng,lat] points
                            let pts = []
                            if(shapes.xys && shapes.xys.length){
                                $.each(shapes.xys,function(_k,ring){
                                    if(ring && ring.length){
                                        $.each(ring,function(__k,xy){
                                            if(xy && xy.length>=2){
                                                pts.push([xy[0]*1, xy[1]*1])
                                            }
                                        })
                                    }
                                })
                            }

                            if(pts.length){
                                // match Item Details pivot: bounds center
                                let c = null
                                try{
                                    if(layer.getBounds && typeof layer.getBounds === "function"){
                                        c = layer.getBounds().getCenter()
                                    }
                                }catch(_e){}
                                let cx = (c ? c.lng : (shapes.bb[0][0] + shapes.bb[2][0]) / 2)
                                let cy = (c ? c.lat : (shapes.bb[0][1] + shapes.bb[2][1]) / 2)

                                function _rotPoint(p,deg){
                                    let rad = (deg * Math.PI) / 180
                                    let cos = Math.cos(rad)
                                    let sin = Math.sin(rad)
                                    let x = (p[0] - cx)
                                    let y = (p[1] - cy)
                                    return [
                                        (x * cos + y * sin) + cx,
                                        (y * cos - x * sin) + cy
                                    ]
                                }

                                // "unrotate" by -rotation, then take axis-aligned bounds
                                let checkPts = pts
                                if(rot){
                                    checkPts = pts.map(function(p){ return _rotPoint(p, -rot) })
                                }

                                let minX = Infinity, maxX = -Infinity, minY = Infinity, maxY = -Infinity
                                $.each(checkPts,function(_i,p){
                                    let px = p[0], py = p[1]
                                    if(px < minX) minX = px
                                    if(px > maxX) maxX = px
                                    if(py < minY) minY = py
                                    if(py > maxY) maxY = py
                                })

                                if(isFinite(minX) && isFinite(maxX) && isFinite(minY) && isFinite(maxY)){
                                    let _rnd = function(n){
                                        if(!isFinite(n)) return n;
                                        return Math.round(n * 1000000) / 1000000;
                                    }
                                    layer.attributes.data.width  = _rnd(Math.abs(maxX - minX))
                                    layer.attributes.data.height = _rnd(Math.abs(maxY - minY))
                                    layer.attributes.data.x = _rnd(minX)
                                    layer.attributes.data.y = _rnd(maxY)
                                }
                            }
                        }catch(_e){}

                        other_shapes = floorplan.search_in_bounds(layer.getBounds())
                    break;
                }
                if(floorplan.advance_calculation){
                    layer.attributes.data.neighbor = {
                        top:[],
                        left:[],
                        right:[],
                        bottom:[],
                    }
                    swf_map.calc_overlaps(layer)
                }
                switch(layer.attributes.data.shape_type){
                    case "evenpolygon":
                    case "circle":
                    case "polycircle":
                        layer.attributes.data.radius = Math.max(...layer.warp_util.get_shape_bounds({shape:"target"}).d)
                    break;
                    case "clipcircle":
                        let d_angle = layer.attributes.data.end_angle - layer.attributes.data.start_angle
                        if(d_angle<0){
                            d_angle = 360 + layer.attributes.data.end_angle - layer.attributes.data.start_angle
                        }
                        let circle_area = (360/d_angle) * layer.attributes.data.area
                        layer.attributes.data.radius = Math.sqrt(circle_area / Math.PI)
                    break;
                }
                floorplan.process_feature_image({layer:layer,data:layer.attributes.data})
                // if(layer.attributes.data.image){
                //     if(layer.attributes.data.image_timer){
                //         clearTimeout(layer.attributes.data.image_timer)
                //     }
                //     layer.attributes.data.image_timer = setTimeout(function(){
                //         let pt0 = layer.getLatLngs()[0][0]
                //         let pt1 = layer.getLatLngs()[0][1]
                //         let ptn = layer.getLatLngs()[0][layer.getLatLngs()[0].length-1]
                //         let dim = {
                //             rotation:layer.attributes.data.rotation,
                //             height:swf_geom.calc_distance([[pt0.lng,pt0.lat],[pt1.lng,pt1.lat]]),
                //             width:swf_geom.calc_distance([[ptn.lng,ptn.lat],[pt0.lng,pt0.lat]]),
                //             resize:100,
                //         }
                //         dim.x = layer.warp_util.target_bounds.c[0] - (dim.width/2)
                //         dim.y = layer.warp_util.target_bounds.c[1] + (dim.height/2)
                //         let draw_image_data = {
                //             name:layer.attributes.data.layer+"_"+layer.attributes.data.id,
                //             image:layer.attributes.data.image.image,
                //             x:dim.x,
                //             y:dim.y,
                //             width:dim.width,
                //             height:dim.height,
                //             rotation:dim.rotation,
                //             resize:dim.resize/100,
                //         }
                //         layer.attributes.data.image = {...draw_image_data}
                //         swf_map.add_base_image(draw_image_data)
                //         clearTimeout(layer.attributes.data.image_timer)
                //         delete layer.attributes.data.image_timer
                //     },500)
                // }
            }
            process_feature_image(params){
                let default_params = {
                    layer:null,
                    data:null,
                    image:null,
                    add_base_image_params:null,
                }
                params = {...default_params,...params}
                let layer = params.layer
                let data = params.data
                let image = params.image
                let add_base_image_params = params.add_base_image_params
                if(image===null && data.hasOwnProperty('image')){
                    image = data.image
                }
                if(image){
                    if(data.image_timer){
                        clearTimeout(data.image_timer)
                    }
                    data.image_timer = setTimeout(function(){
                        let pt0 = layer.getLatLngs()[0][0]
                        let pt1 = layer.getLatLngs()[0][1]
                        let ptn = layer.getLatLngs()[0][layer.getLatLngs()[0].length-1]
                        let dim = {
                            rotation:data.rotation,
                            height:swf_geom.calc_distance([[pt0.lng,pt0.lat],[pt1.lng,pt1.lat]]),
                            width:swf_geom.calc_distance([[ptn.lng,ptn.lat],[pt0.lng,pt0.lat]]),
                            resize:100,
                        }
                        dim.x = layer.getCenter().lng - (dim.width/2)
                        dim.y = layer.getCenter().lat + (dim.height/2)
                        let draw_image_data = {
                            name:data.layer+"_"+data.id,
                            image:image.image,
                            x:dim.x,
                            y:dim.y,
                            width:dim.width,
                            height:dim.height,
                            rotation:dim.rotation,
                            resize:dim.resize/100,
                        }
                        if(image.hasOwnProperty('ver')){
                            draw_image_data = image.ver
                        }
                        data.image = {...draw_image_data}
                        swf_map.add_base_image({...draw_image_data,...add_base_image_params})
                        clearTimeout(data.image_timer)
                        delete data.image_timer
                    },500)
                }
            }
        }
