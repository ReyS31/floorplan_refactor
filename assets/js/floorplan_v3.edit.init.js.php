        $(document).ready(function(){
            let map_container = $("#floorplan_cube").parent().parent().parent()
            if(map_container.width()>0 && map_container.height()>0){
                $("#floorplan1").css({
                    "height":map_container.height()+"px",
                    "width":map_container.width()+"px",
                })
            }
            $(".spinning_loader").hide()
            iterate_leaflet(function(){
                init_floorplan('<?= $floorplan_id ?>')
            })
        })
        function init_floorplan(floorplan_id,callback=null){
            server({
                action:"GET_FLOORPLAN_LIST",
                event_id:'<?= $event_id ?>',
                size:128,
                show:1,
            },function(floorplans){
                let base_image_ver = null
                $.each(floorplans,function(index,floorplan){
                    if(floorplan.id == floorplan_id){
                        if(floorplan.settings){
                            if(floorplan.settings.base_image){
                                if(floorplan.settings.base_image.ver){
                                    base_image_ver = floorplan.settings.base_image.ver
                                }
                            }
                        }
                    }
                })
                let floorplan_api_object = {
                    action:"GET_FLOORPLAN",
                    floorplan_id:floorplan_id,
                }
                // if(typeof get_memory(`${floorplan_id}_base_${base_image_ver}`) == 'string'){
                //     floorplan_api_object.base_image_ver = base_image_ver
                // }
                server(floorplan_api_object,function(floorplan_response_object){
                    let swf_floorplan_object = {
                        floorplan_id:floorplan_id,
                        element:$("#floorplan_cube"),
                        height:floorplan_response_object.height,
                        width:floorplan_response_object.width,
                        highlight_color:"#800080",
                        quick_draw:function(){
                            $("[layer='booth']").find('.extra_input_container').hide();
                            swf_map.draw({layer_name:'booth',type:'rectangle',continuous:true,});
                        },
                    }
                    let booth_style_category = {
                        "status_id;EQ0":{
                            fillColor:'#00FF00',
                        },
                        "status_id;EQ1":{
                            fillColor:'#89CFF0',
                        },
                        "status_id;EQ2":{
                            fillColor:'#ffa500',
                        },
                        "status;EQavailable":{
                            fillColor:'#00FF00',
                        },
                        "status;EQsold":{
                            fillColor:'#89CFF0',
                        },
                        "status;EQin option":{
                            fillColor:'#ffa500',
                        },
                    }
                    let floorplan_settings = floorplan_response_object.settings
                    if(typeof floorplan_settings == "string"){
                        floorplan_settings = JSON.parse(floorplan_settings)
                    }
                    if(floorplan_settings){
                        if(floorplan_settings.base_image){
                            swf_floorplan_object['image'] = floorplan_settings.base_image
                        }
                        if(floorplan_settings.grid_x){
                            swf_floorplan_object['grid_x'] = floorplan_settings.grid_x
                        }
                        if(floorplan_settings.grid_y){
                            swf_floorplan_object['grid_y'] = floorplan_settings.grid_y
                        }
                        if(floorplan_settings.booth_style_category){
                            booth_style_category = floorplan_settings.booth_style_category
                        }
                    }
                    swf_map = new swf_floorplan(swf_floorplan_object)
                    swf_map.merge_callback                                          =   function() {
                                                                                            setTimeout(() => {
                                                                                                server_save_all(()=>console.log('auto save after merge'));
                                                                                            }, 1000);
                                                                                        }
                    swf_map.floorplan_settings = floorplan_settings
                    swf_map.name = floorplan_response_object.name
                    swf_map.floorplan_id = floorplan_id
                    swf_map.event_id = floorplan_response_object.event_id
                    swf_map.ready(function(){
                        let trigger_ready = true
                        ensure_floorplan_nav_controls();
                        launch_control_panel({name:swf_map.name,id:swf_map.floorplan_id,floorplans:floorplans})
                        setTimeout(function(){
                            if($("#floorplan_base_image_cube").children().length==0){
                                $("#floorplan_base_image_cube").html(render_base_image_layer())
                            }
                        },1000)
                        swf_map.make_layer({
                            name:"hall",
                            alias:"Hall",
                            order:1000,
                            draw_mode:["rectangle","polygon","evenpolygon","polycircle","clipcircle"],
                            accounted_for_neighbor:0,
                            public:1,
                            traversable:1,
                            influence_price:0,
                            feature_options:{
                                label:1,
                                label_position:"top left",
                                label_color:"#333333",
                                label_rotation:0,
                            },
                            delete:false,
                        })
                        swf_map.make_layer({
                            name:"booth",
                            alias:"Booth",
                            order:2000,
                            draw_mode:["rectangle","polygon","evenpolygon","polycircle","clipcircle"],
                            accounted_for_neighbor:1,
                            public:1,
                            traversable:0,
                            influence_price:0,
                            style_category:booth_style_category,
                            feature_options:{
                                label:1,
                                label_position:"top left",
                                label_color:"#333333",
                                label_rotation:0,
                            },
                            attributes_include_item:[
                                "reduction",
                                "surface",
                                "status_id",
                                "status",
                                "floor",
                                "ceil",
                                "overlaps",
                                "booth_id",
                                "neighbor_type",
                                "lock_neighbor_type",
                                "customer_name",
                                "package_name",
                            ],
                            events:{
                                dblclick:launch_booth_details
                            },
                            delete:false,
                            default_properties:{
                                status:"available",
                            }
                        })
                        server({
                            action:"GET_FLOORPLAN_LAYERS",
                            floorplan_id:swf_map.floorplan_id,
                        },function(response_object){
                            let flp_id = String(swf_map.floorplan_id)
                            if(window['swf_map_auto_save_timeout_'+flp_id]){
                                clearTimeout_sync(window['swf_map_auto_save_timeout_'+flp_id])
                            }
                            if(window['swf_map_auto_save_interval_'+flp_id]){
                                clearInterval_sync(window['swf_map_auto_save_interval_'+flp_id])
                            }
                            if(window['swf_map_get_rcb_now_timeout_'+flp_id]){
                                clearInterval(window['swf_map_get_rcb_now_timeout_'+flp_id])
                            }
                            window['swf_map_auto_save_timeout_'+flp_id] = setTimeout_sync(function(){
                                if(swf_map && $("#floorplan1").length>0){
                                    let interval_id = setInterval_sync(function(i){
                                        let break_interval = true
                                        if(swf_map){
                                            if(swf_map.floorplan_id == flp_id){
                                                if(swf_map.enable_auto_save && swf_map.active_mode == "select" && $("#floorplan1").length>0){
                                                    get_user_floorplan(function(){
                                                        server_save_all()
                                                        break_interval = false
                                                    })
                                                }
                                            }
                                        }
                                        if(break_interval){
                                            clearInterval_sync(i)
                                            clearInterval_sync(window['swf_map_auto_save_interval_'+flp_id])
                                        }
                                    },300000,"minute")
                                }else{
                                    clearTimeout_sync(window['swf_map_auto_save_timeout_'+flp_id])
                                }
                            },300000,"minute")
                            window['swf_map_get_rcb_now_timeout_'+flp_id] = setInterval(function(){
                                if(swf_map && $("#floorplan1").length>0){
                                    get_rcb_now()
                                }
                            },10000)
                            swf_map.advance_calculation = false
                            $.each(response_object,function(k,v){
                                let settings = v.settings
                                if(typeof settings == "string"){
                                    settings = JSON.parse(settings)
                                }
                                settings.name = v.id
                                settings.alias = v.name
                                if(!(settings.order)){
                                    settings.order = ((k+3)*1000)
                                }
                                if(v.hasOwnProperty("influence_price_flag")){
                                    settings.influence_price = v.influence_price_flag
                                }
                                if(settings){
                                    if(settings.name){
                                        swf_map.make_layer(settings)
                                    }
                                }
                                let json = v.json
                                if(typeof json == "string"){
                                    json = JSON.parse(json)
                                }
                                if(json){
                                    if(json.hasOwnProperty("features")){
                                        swf_map.import_layer(json)
                                    }
                                }
                            })
                        })
                        if(floorplan_response_object.json){
                            if(floorplan_response_object.json.hasOwnProperty("features")){
                                trigger_ready = false
                                let sorted_json = JSON.parse(JSON.stringify(floorplan_response_object.json))
                                sorted_json.features = []
                                $.each(floorplan_response_object.json.features,function(k,v){
                                    if(v.properties.layer=='booth'){
                                        if(!v.properties.hasOwnProperty('booth_id')){
                                            v.properties.booth_id = null
                                        }
                                        if(!v.properties.hasOwnProperty('status')){
                                            v.properties.status = "available"
                                        }else{
                                            if(!(v.properties.status)){
                                                v.properties.status = "available"
                                            }
                                        }
                                        sorted_json.features.push(v)
                                    }
                                    if(v.properties.layer=='hall'){
                                        sorted_json.features.push(v)
                                    }
                                })
                                swf_map.import_layer(sorted_json)
                            }
                        }
                        if(trigger_ready){
                            // swf_map.params.element.trigger("swf_floorplan:idle")
                            setTimeout(function(){
                                init_floorplan_layers_selection()
                            }, 1000);
                        }
                    })
                    init_admin_feature()
                })
            })
        }
        function init_admin_feature(){
            swf_map.on("measure",function(){
                $('.set_mode_button').removeClass('blue white-text')
                $(`.set_mode_button[mode='measure']`).addClass('blue white-text')
            })
            swf_map.on("pathfinder",function(){
                $('.set_mode_button').removeClass('blue white-text')
                $(`.set_mode_button[mode='pathfinder']`).addClass('blue white-text')
            })
            swf_map.on("merge_feature",function(){
                $('.set_mode_button').removeClass('blue white-text')
                $(`.set_mode_button[mode='merge_feature']`).addClass('blue white-text')
            })
            swf_map.on("move_grid",function(){
                $('.set_mode_button').removeClass('blue white-text')
                $(`.set_mode_button[mode='move_grid']`).addClass('blue white-text')
            })
            swf_map.on("group_create",function(){
                $(".group_controls").show()
            })
            swf_map.on("group_destroy",function(){
                $(".group_controls").hide()
            })
            swf_map.on("select_feature",function(s,a){
                let data = a.layer.attributes.data
                if(swf_map.active_target == a.layer){
                    if(data.layer == "booth"){
                        launch_booth_sales(data.id)
                    }
                    launch_style_layer_item(data.layer,data.id)
                    launch_detail_layer_item(data.layer,data.id)
                    if(swf_map.base_image.hasOwnProperty(data.layer+"_"+data.id)){
                        $(`[layer='${data.layer}'] .draw_image`).data('real_image',swf_map.base_image[data.layer+"_"+data.id].attributes.data.image)
                        $(`[layer='${data.layer}'] .draw_image`).css({
                            'background-image':`url('${swf_map.base_image[data.layer+"_"+data.id].attributes.data.image}')`
                        })
                    }
                }
            })
            swf_map.calc_booths_type_flag = true
            swf_map.on("idle",function(){
                init_floorplan_layers_selection()
                if(!swf_map.active_target){
                    swf_map.remove_panel(["style_layer_panel","style_feature_panel","detail_feature_panel","booth_sales_panel"])
                }
                $.each(swf_map.layers,function(k,v){
                    if($(`[layer='${k}'].summary`).length>0){
                        let dimension_object = {
                            count:0,
                            sum_area:0,
                            sum_reduction:0,
                            sum_surface:0,
                        }
                        v.eachLayer((l)=>{
                            dimension_object.count++;
                            dimension_object.sum_area += (!isNaN(l.getLayers()[0].attributes.data.area*1)?l.getLayers()[0].attributes.data.area*1:0)
                            dimension_object.sum_reduction += (!isNaN(l.getLayers()[0].attributes.data.reduction*1)?l.getLayers()[0].attributes.data.reduction*1:0)
                            let t_surface = (l.getLayers()[0].attributes.data.area*1) - (l.getLayers()[0].attributes.data.reduction*1)
                            dimension_object.sum_surface += (!isNaN(t_surface)?t_surface:0)
                        })
                        $.each(dimension_object,function(ky,vl){
                            let valx = vl
                            if(ky!="count"){
                                valx = vl.toFixed(2)
                            }
                            $(`[layer='${k}'].summary [name='layer_${ky}']`).val(valx)
                        })
                    }
                })
                if(swf_map.advance_calculation){
                    if(swf_map.calc_booths_type_flag){
                        swf_map.calc_booths_type_flag = false
                        calc_booths_type()
                    }
                }else{
                    swf_map.calc_booths_type_flag = false
                }
                swf_map.advance_calculation = true
            })
            swf_map.on("add_layer",function(s,a){
                let data = swf_map.layers[a].attributes.data
                let alias = data.alias
                let format_html = render_layer(data,alias)
                if($(`[layer='${data.name}']`).length==0){
                    $("#floorplan_layers_cube").append(format_html)
                }
                load_style_to_form(data.feature_options,$(`[layer='${data.name}'].style`))
            })
            swf_map.on("add_base_image",function(s,a){
                if(a=="base"){
                    if($(`[layer='swf_base_image']`).length==0){
                        let format_html = render_base_image_layer()
                        $("#floorplan_base_image_cube").html(format_html)
                        setTimeout(function(){
                            load_base_image_layer()
                        },100)
                    }
                    setTimeout(function(){
                        server_save_all()
                    },200)
                }
            })
            swf_map.on("add_feature",function(s,layer_name,id){
                if(swf_map.advance_calculation){
                    swf_map.calc_booths_type_flag = true
                }
                let layer = swf_map.get_feature(layer_name,id)
                if(layer){
                    if(layer.layer.hasOwnProperty("attributes")){
                        let data = layer.layer.attributes.data
                        let alias = ""
                        if(data.name){
                            alias = data.name.substr(0,1).toUpperCase()+(data.name.split("")).slice(1).join("")
                        }
                        render_layer_item(data,alias)
                        if(swf_map.calc_booths_type_flag === false){
                            if(swf_map.layers[layer_name].attributes.data.influence_price){
                                get_booth_type(layer.layer)
                            }
                        }
                        if($(`[item='${data.id}'].style:visible`).length>0){
                            load_style_to_form(data.feature_options,$(`[item='${data.id}'].style`))
                        }
                        if($(`[item='${data.id}'].dimension:visible`).length>0){
                            load_dimension_to_form(data,$(`[item='${data.id}'].dimension`))
                        }
                    }
                }
            })
            swf_map.on("remove_feature",function(s,layer_name,id,data){
                $.each(data.neighbors,function(k,v){
                    let layer = swf_map.get_feature(...v)
                    if(layer){
                        if(layer.layer.attributes.data.layer == "booth"){
                            get_booth_type(layer.layer)
                        }
                    }
                })
            })
            swf_map.on("change_feature",function(s,layer_name,id){
                let layer = swf_map.get_feature(layer_name,id)
                if(layer){
                    let data = layer.layer.attributes.data
                    data.changed = 1
                    if(data.shape_type == "polygon"){
                        let valx = 0
                        if($(`[item='${data.id}'] .dimension [name='reduction']`).val()){
                            valx = $(`[item='${data.id}'] .dimension [name='reduction']`).val()
                        }
                        data.surface = data.area - valx
                    }
                    if(swf_map.calc_booths_type_flag === false){
                        get_booth_type(layer.layer)
                    }
                    load_dimension_to_form(data,$(`[item='${data.id}'] .dimension`))
                }
            })
        }
        function init_floorplan_layers_selection(){
            if(swf_map){
                $(".floorplan_selector_content.map_not_ready").removeClass("map_not_ready")
                if(swf_map.hasOwnProperty('floorplan_id')){
                    if(swf_map.floorplan_id){
                        register_user_floorplan(swf_map.floorplan_id)
                    }
                }
            }
            $('.set_mode_button').removeClass('blue white-text')
            $(`.set_mode_button[mode='disable']`).addClass('blue white-text')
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
                let visible_flag = ""
                let invisible_flag = ""
                if(v.show_flag==1){
                    invisible_flag = "display:none;"
                }else{
                    visible_flag = "display:none;"
                }
                format_html += `<div class="col s12" style="position:relative;order:${v.order};width:6vmin;height:6vmin;" floorplan="${v.id}" onmouseenter="if($('#floorplan_control_panel:visible').length==0){$(this).find('.floorplan_selector_text').addClass('show')}" onmouseleave="$(this).find('.floorplan_selector_text').removeClass('show')">
                    <div class="valign-wrapper floorplan_selector_text">
                        <div class="valign-wrapper" style="margin-right:1rem">
                            <div class="valign-wrapper on" style="flex-grow:0;flex-shrink:0;${visible_flag}" onclick="$(this).siblings('.off').toggle();$(this).toggle();toggle_floorplan_flag('${v.id}',0);"><span class="material-symbols-outlined">visibility</span></div>
                            <div class="valign-wrapper off" style="flex-grow:0;flex-shrink:0;${invisible_flag}" onclick="$(this).siblings('.on').toggle();$(this).toggle();toggle_floorplan_flag('${v.id}',1);"><span class="material-symbols-outlined">visibility_off</span></div>
                        </div>
                        <div class="valign-wrapper">${v.name}</div>
                        <div class="floorplan_selector_control" style="height:100%;margin-left:1rem;">
                            <div class="valign-wrapper" style="50%" onclick="bring_floorplan_backward('${v.id}')">
                                <span class="material-symbols-outlined">keyboard_arrow_up</span>
                            </div>
                            <div class="valign-wrapper" style="50%" onclick="bring_floorplan_forward('${v.id}')">
                                <span class="material-symbols-outlined">keyboard_arrow_down</span>
                            </div>
                        </div>
                    </div>
                    <div class="valign-wrapper floorplan_selector_content ${(swf_map.floorplan_id == v.id?'active':'')} map_not_ready" style="cursor:pointer;${floorplan_bg}" switch_floorplan_id="${v.id}" onclick="switch_floorplan('${v.id}')"></div>
                    <div class="floorplan_selector_user_count_container" style="display:none;position:absolute;transform:translate(-50%,-50%);top:95%;left:50%;background-color:white;padding:0.2vh 0.5vh;border-radius:2vh;font-size:1vh;border:1px solid var(--color_text_dark);">
                        <div class="valign-wrapper">
                            <span class="material-symbols-outlined">person_edit</span>
                            &nbsp;
                            <span class="user_count">-</span>
                        </div>
                    </div>
                </div>`
            })
            format_html += `<div class="col s12 floorplan_selector_control" style="position:relative;order:999999;width:6vmin;height:6vmin;" onclick="launch_new_floorplan()" onmouseenter="if($('#floorplan_control_panel:visible').length==0){$(this).find('.floorplan_selector_text').addClass('show')}" onmouseleave="$(this).find('.floorplan_selector_text').removeClass('show')">
                <div class="valign-wrapper floorplan_selector_text">
                    <div class="valign-wrapper">Add Floorplan</div>
                </div>
                <div class="valign-wrapper floorplan_selector_content" style="justify-content:center;color:white;cursor:pointer;">
                    <span class="material-symbols-outlined">map</span>
                </div>
            </div>`
            format_html = $(`<div id="floorplan_selector_panel" class="row" style="gap:1vmin 0;height:fit-content;">
            <style>
                .floorplan_selector_content.map_not_ready:not(.active){
                    opacity:0;
                }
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
            </div>`)
            if(!(window['bring_floorplan_forward'])){
                format_html.find(".floorplan_selector_control").remove()
            }
            return format_html
        }
        function bring_floorplan_forward(id){
            let data = calc_order('floorplan',id,$("#floorplan_selector_panel>div:not(.floorplan_selector_control)"))
            if(data.o.aa == data.l.a.css("order")){
                data.o.aa = Math.floor((data.o.aa+1000)/1000)*1000
            }
            $(`#floorplan_selector_panel>div[floorplan='${id}']`).css({"order":data.o.aa})
            server_save_floorplan({order:data.o.aa,id:id})
        }
        function bring_floorplan_backward(id){
            let data = calc_order('floorplan',id,$("#floorplan_selector_panel>div:not(.floorplan_selector_control)"))
            if(data.o.bb == data.l.b.css("order")){
                data.o.bb = Math.ceil((1000 + data.o.bb)/2)
            }
            $(`#floorplan_selector_panel>div[floorplan='${id}']`).css({"order":data.o.bb})
            server_save_floorplan({order:data.o.bb,id:id})
        }
        function toggle_floorplan_flag(id,value){
            server_save_floorplan({show_flag:value*1,id:id})
        }
        function switch_floorplan(id){
            if($(`[switch_floorplan_id='${id}'].map_not_ready`).length==0){
                register_user_floorplan(id,function(){
                    if(id == swf_map.floorplan_id){
                        $("#floorplan_control_panel").fadeIn()
                    }else{
                        let n_id = String(id)
                        $("#floorplan_selector_panel [floorplan]").removeClass("active")
                        $(`#floorplan_selector_panel [floorplan='${id}']`).addClass("active")
                        $("#floorplan_control_panel").fadeIn(function(){
                            swf_map.destroy();
                            swf_map = null
                            init_floorplan(n_id)
                        })
                    }
                })
            }
        }
        function launch_delete_floorplan(){
            let format_html = `<div id="new_floorplan_cube" class="row" style="padding-top:4vh;">
                <div class="col s12 valign-wrapper">
                    <p>
                        <b>Warning:</b> You are about to delete this floorplan. This action is irreversible and will permanently remove the floorplan along with all associated data, including exhibitor-to-booth relations, configurations, and any linked records. Please ensure you have backed up any necessary information before proceeding. Are you sure you want to continue?
                    </p>
                </div>
                <div class="col s12 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        Delete all booths from event ?
                    </div>
                    <div style="width:30%;">
                        <select class="browser-default" id="delete_all_booth_selector">
                            <option value="0">No</option>
                            <option value="1">Yes</option>
                        </select>
                    </div>
                </div>
                <div class="col s12">
                    <div class="btn-small but" onclick="delete_floorplan()">
                        Yes, I understand and I want to delete this floorplan
                    </div>
                </div>
            </div>`
            launch_dynamic_popup(format_html)
        }
        function delete_floorplan(){
            server({
                action:'DELETE_FLOORPLAN',
                floorplan_id:swf_map.floorplan_id,
                with_booths:$("#delete_all_booth_selector").val()??0,
            },function(response_object){
                remove_all_popup()
            })
        }
        function launch_new_floorplan(){
            let format_html = `<div id="new_floorplan_cube" class="row" style="padding-top:4vh;">
                <div class="col s12 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        Name
                    </div>
                    <div style="width:50%;">
                        <input type="text" class="browser-default" name="name" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                    </div>
                </div>
                <div class="col s12 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        Width&nbsp;&nbsp;<i>(in meter)</i>
                    </div>
                    <div style="width:50%;">
                        <input type="number" min="1" step="0.01" id="new_floorplan_width" class="browser-default" name="width" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                    </div>
                </div>
                <div class="col s12 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        Length&nbsp;&nbsp;<i>(in meter)</i>
                    </div>
                    <div style="width:50%;">
                        <input type="number" min="1" step="0.01"  id="new_floorplan_length class="browser-default" name="height" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                    </div>
                </div>
                <div class="col s12">
                    <div class="btn-small but" onclick="new_floorplan()">
                        Add Floorplan
                    </div>
                </div>
            </div>`
            launch_popup_window(format_html)
        }
        function new_floorplan(){
            let server_params = {
                name:$("#new_floorplan_cube [name='name']").val(),
                width:$("#new_floorplan_cube [name='width']").val()*1,
                height:$("#new_floorplan_cube [name='height']").val()*1,
            }
            let show_error = true
            if(server_params.width && server_params.height){
                if(server_params.width>0 && server_params.height>0){
                    show_error = false
                    server_save_floorplan(server_params,function(response_object){
                        popup_close()
                    })
                }
            }
            if(show_error){
                $("#new_floorplan_cube [name='name'],#new_floorplan_cube [name='width'],#new_floorplan_cube [name='height']").each(function(k,v){
                    if(!($(v).val())){
                        $(v).css({"outline":"1px solid red"})
                        setTimeout(function(){
                            $(v).css({"outline":"unset"})
                        }, 2000);
                    }
                })
            }
        }
        function render_control_panel(data){
             const member_id_allowed = [
                "f61fcaf9-2c58-452d-838d-c226c913bd77",
                "60e9cac7-57d9-4e71-90c8-6fdc91fe7df2",
                "695924ca-f846-4bd2-b6e0-9e3023dabcdf",
                "d193243a-2bb8-453c-bcef-8d49f3b00493",
                "a488cc5e-0f0f-4c1e-8351-8af9560b935f",
                "d44fc8ff-cd8d-4f1f-8bae-fcab5794d95a",
                "84cd77c7-cd3d-41cf-b815-995e28f253ee",
                "f2206f64-269a-4ee2-9745-b4911a5e8be2",
                "beba1abe-4d69-41a3-a8e6-398e355051a1",
                "f4d33fde-c74b-409d-a4b7-09c0f9eb127e",
                "a03d811a-0c79-44ce-9214-225ccf5a3679",
                "ea57cc75-a175-42fe-828c-45bc82f9162e",
                "8448254c-cf5b-4d1f-8c6f-965245e186b9",
                "9e2a02c1-f715-4a8e-b0ea-fa144e51b305",
                "73b90305-e41b-4d6a-8e69-25e84daba58f",
                "5a04b7f4-7e3a-4c71-abc1-80a970f8843a",
                "74706f53-04ad-4974-87dd-40d95299766f",
                "559a18ec-55b5-4816-b8c2-59b342136098",
                "102369cb-3d92-4a64-b1f9-03953381a5c0",
                
                // Biz 
                "6eedb237-4be7-4297-8a49-dcd27cd29650",
                "2915029c-5212-4a52-8d84-b372154cb451",
                "24fa2068-d738-4b93-bf20-aa9fcdce2f94",
                "c6b25b8f-4cfb-4e86-896f-a69dc8263b06",
                "60e9cac7-57d9-4e71-90c8-6fdc91fe7df2",
                "1c4e7f74-3156-444a-bd66-75d1293462ef",
                "02476725-4f9a-445a-9c3c-382f7dcd4839",
                "644e3daf-c68e-498d-8093-bb2db0a3d5d2",
                "19b785f3-d113-40f2-942d-6f365a8d0fae",
                "f98d2fc2-4f5a-4328-a655-f26f1f0c5937",
                "9eb26e10-e6ee-49bd-b03d-65d4029eeab0",
                "f66437bd-5f6b-4ed7-ad0c-1d1a53063ece",
                "d26a6122-4e8b-468a-aa0b-98ff48043a4e",
            ];

            const member_id = '<?= $_SESSION["member_id"] ?>'

            let export_html = '';
            if(member_id_allowed.includes(member_id)) {
                export_html = ` <div class="col s3">
                                    <div class="valign-wrapper btn-small but form_grid_toggler" onclick="toddoo_floorplan_export_all();">
                                        <span class="material-symbols-outlined">file_export</span>&nbsp;Export
                                    </div>
                                </div>`
            }

            let format_html = `<div style="display:none"><div style="display:flex;gap:1vmin;">
                <div id="floorplan_control_panel" floorplan="${data.id}" class="z-depth-1" style="z-index:100000;border-radius:2vmin;padding:1vmin;background-color:white;">
                    <style>
                        #floorplan_control_panel>div::-webkit-scrollbar {
                        height: 0px;
                        width: 0px;
                        }
                    </style>
                    <div class="row" style="width:450px;gap:1vmin;max-height:70vh;overflow:auto">
                        <div class="col s10 h3 floorplan_title" style="font-weight:700;cursor:pointer;" onclick="$(this).hide();$('#floorplan_name').parent().fadeIn();">
                            ${data.name}
                        </div>
                        <div class="col s10" style="display:none;">
                            <input type="text" id="floorplan_name" class="browser-default;" style="height:4.2vh;border-radius:1vmin;" value="${data.name}" onblur="$(this).parent().hide();$('.floorplan_title').fadeIn();" onchange="$('.floorplan_title').html($(this).val());$(this).parent().hide();$('.floorplan_title').fadeIn();save_floorplan();">
                        </div>
                        <div class="col s2 h3 valign-wrapper" style="justify-content:center;cursor:pointer;" onclick="$('#floorplan_control_panel').fadeOut();">
                            <span class="material-symbols-outlined" style="font-size:2vh;">arrow_right</span>
                        </div>
                        <div class="col s12">
                            <div style="font-size:.75rem;line-height:1.5">Floorplan URL</div>
                            <div><u id="floorplan_url" style="cursor:pointer;"></u></div>
                        </div>
                        <div class="col s12">
                            <div class="h3" style="margin-bottom:0.5vmin;" onclick="$('#floorplan_cp_cube').toggle()">
                                Main Controls
                            </div>
                            <div class="row" style="gap:1vmin;" id="floorplan_cp_cube">
                                <div class="col s3">
                                    <div class="valign-wrapper btn-small but save_all_button" onclick="server_save_all();">
                                        <span class="material-symbols-outlined">save</span>&nbsp;Save
                                    </div>
                                </div>
                                <div class="col s3">
                                    <div class="valign-wrapper btn-small but set_mode_button blue white-text" mode="disable" onclick="swf_map.set_mode('disable');">
                                        <span class="material-symbols-outlined">pan_tool</span>&nbsp;View
                                    </div>
                                </div>
                                <div class="col s3">
                                    <div class="valign-wrapper btn-small but set_mode_button" mode="measure" onclick="swf_map.set_mode('measure');">
                                        <span class="material-symbols-outlined">straighten</span>&nbsp;Measure
                                    </div>
                                </div>
                                <div class="col s3">
                                    <div class="btn-small but set_mode_button" mode="move_grid" onclick="swf_map.set_mode('move_grid');">
                                        <span class="material-symbols-outlined">table_view</span>&nbsp;Move Grid
                                    </div>
                                </div>
                                <div class="col s3" zoom_mode="0">
                                    <div class="valign-wrapper btn-small but" onclick="launch_layer_detail();">
                                        <span class="material-symbols-outlined">stacks</span>&nbsp;Add Layers
                                    </div>
                                </div>
                                <div class="col s3" zoom_mode="0">
                                    <div class="valign-wrapper btn-small but set_mode_button" mode="pathfinder" onclick="swf_map.set_mode('pathfinder');">
                                        <span class="material-symbols-outlined">route</span>&nbsp;Routing
                                    </div>
                                </div>
                                <div class="col s3" zoom_mode="0">
                                    <div class="valign-wrapper btn-small but set_mode_button" mode="merge" onclick="swf_map.set_mode('merge_feature');">
                                        <span class="material-symbols-outlined">dashboard</span>&nbsp;Merge
                                    </div>
                                </div>
                                <div class="col s3">
                                    <div class="valign-wrapper btn-small but form_grid_toggler" onclick="toggle_form_grid()">
                                        <span class="material-symbols-outlined">widgets</span>&nbsp;Grid Form
                                    </div>
                                </div>
                                <div class="col s3">
                                    <div class="valign-wrapper btn-small but form_grid_toggler" onclick="if(swf_map.active_target){swf_map.bring_feature_forward({feature:swf_map.active_target})}">
                                        <span class="material-symbols-outlined">arrow_drop_up</span>&nbsp;Forward
                                    </div>
                                </div>
                                <div class="col s3">
                                    <div class="valign-wrapper btn-small but form_grid_toggler" onclick="if(swf_map.active_target){swf_map.bring_feature_backward({feature:swf_map.active_target})}">
                                        <span class="material-symbols-outlined">arrow_drop_down</span>&nbsp;Backward
                                    </div>
                                </div> 
                                ${export_html}
                                <div class="col s12">
                                    <div class="valign-wrapper btn-small but form_grid_toggler" onclick="launch_delete_floorplan()" style="background-color:var(--color_alert);">
                                        Delete This Floorplan
                                    </div>
                                </div>
                                <div class="col s12">
                                    <div class="row" style="padding:0.5vmin 0;display:flex;padding-right:1rem;">
                                        <div class="col s4 valign-wrapper" style="padding-top:3px;flex-grow:1;">Snap To</div>
                                        <div class="col">
                                            <p style="margin:unset;">
                                                <label>
                                                    <input type="checkbox" onchange="(this.checked?swf_map.enable_snap_to_grid():swf_map.disable_snap_to_grid())"/>
                                                    <span style="padding-top:2px">Grids</span>
                                                </label>
                                            </p>
                                        </div>
                                        <div class="col">
                                            <p style="margin:unset;">
                                                <label>
                                                    <input type="checkbox" onchange="(this.checked?swf_map.enable_snap_to_layer():swf_map.disable_snap_to_layer())"/>
                                                    <span style="padding-top:2px">Layers</span>
                                                </label>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col s12" zoom_mode="0">
                                    <div class="row" style="padding:0.5vmin 0;display:flex;padding-right:1rem;">
                                        <div class="col s4 valign-wrapper" style="padding-top:3px;flex-grow:1;">Grids</div>
                                        <div class="col">
                                            <p style="margin:unset;">
                                                <label>
                                                    <input type="checkbox" onchange="(this.checked?swf_map.show_grid(0.5):swf_map.hide_grid(0.5))"/>
                                                    <span style="padding-top:2px">0.5</span>
                                                </label>
                                            </p>
                                        </div>
                                        <div class="col">
                                            <p style="margin:unset;">
                                                <label>
                                                    <input type="checkbox" onchange="(this.checked?swf_map.show_grid(1):swf_map.hide_grid(1))"/>
                                                    <span style="padding-top:2px">1</span>
                                                </label>
                                            </p>
                                        </div>
                                        <div class="col">
                                            <p style="margin:unset;">
                                                <label>
                                                    <input type="checkbox" onchange="(this.checked?swf_map.show_grid(3):swf_map.hide_grid(3))"/>
                                                    <span style="padding-top:2px">3</span>
                                                </label>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col s12" zoom_mode="1" style="display:none;">
                                    <div class="row" style="padding:0.5vmin 0;display:flex;padding-right:1rem;">
                                        <div class="col s4 valign-wrapper" style="padding-top:3px;flex-grow:1;">Grids</div>
                                        <div class="col">
                                            <p style="margin:unset;">
                                                <label>
                                                    <input type="checkbox" onchange="(this.checked?swf_map.show_grid({name:'booth',size:0.1}):swf_map.hide_grid({name:'booth',size:0.1}))"/>
                                                    <span style="padding-top:2px">0.1</span>
                                                </label>
                                            </p>
                                        </div>
                                        <div class="col">
                                            <p style="margin:unset;">
                                                <label>
                                                    <input type="checkbox" onchange="(this.checked?swf_map.show_grid({name:'booth',size:0.5}):swf_map.hide_grid({name:'booth',size:0.5}))"/>
                                                    <span style="padding-top:2px">0.5</span>
                                                </label>
                                            </p>
                                        </div>
                                        <div class="col">
                                            <p style="margin:unset;">
                                                <label>
                                                    <input type="checkbox" onchange="(this.checked?swf_map.show_grid({name:'booth',size:1}):swf_map.hide_grid({name:'booth',size:1}))"/>
                                                    <span style="padding-top:2px">1</span>
                                                </label>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="h3 group_controls" style="margin-bottom:0.5vmin;display:none;">
                                Group Controls
                            </div>
                            <div class="row group_controls" style="gap:1vmin;display:none;">
                                <div class="col s12">
                                    <div>Arrange Group Items</div>
                                    <div class="row" style="padding:0.5vmin 0">
                                        <div class="col s12" style="display:flex;flex-wrap:wrap;gap:0.5rem;">
                                            <div class="btn-small but" style="width:fit-content" onclick="swf_map.group_selection_arrange('top');">
                                                Top
                                            </div>
                                            <div class="btn-small but" style="width:fit-content" onclick="swf_map.group_selection_arrange('right');">
                                                Right
                                            </div>
                                            <div class="btn-small but" style="width:fit-content" onclick="swf_map.group_selection_arrange('bottom');">
                                                Bottom
                                            </div>
                                            <div class="btn-small but" style="width:fit-content" onclick="swf_map.group_selection_arrange('left');">
                                                Left
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col s12">
                                    <div>H-Align Group Items</div>
                                    <div class="row" style="padding:0.5vmin 0">
                                        <div class="col s12" style="display:flex;flex-wrap:wrap;gap:0.5rem;">
                                            <div class="btn-small but" style="width:fit-content" onclick="swf_map.group_selection_align('left');">
                                                Left
                                            </div>
                                            <div class="btn-small but" style="width:fit-content" onclick="swf_map.group_selection_align('center');">
                                                Center
                                            </div>
                                            <div class="btn-small but" style="width:fit-content" onclick="swf_map.group_selection_align('right');">
                                                Right
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col s12">
                                    <div>V-Align Group Items</div>
                                    <div class="row" style="padding:0.5vmin 0">
                                        <div class="col s12" style="display:flex;flex-wrap:wrap;gap:0.5rem;">
                                            <div class="btn-small but" style="width:fit-content" onclick="swf_map.group_selection_align('top');">
                                                Top
                                            </div>
                                            <div class="btn-small but" style="width:fit-content" onclick="swf_map.group_selection_align('middle');">
                                                Middle
                                            </div>
                                            <div class="btn-small but" style="width:fit-content" onclick="swf_map.group_selection_align('bottom');">
                                                Bottom
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col s12">
                                    <div class="btn-small but" onclick="swf_map.group_selection_apply_changes();">
                                        <span class="material-symbols-outlined">check_circle</span>&nbsp;Apply Group Changes
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col s12 row" style="gap:0;">
                            <div class="col s12">
                                <div class="h3" style="margin-bottom:0.5vmin;" onclick="$('#floorplan_panels_cube').toggle()">
                                    Panels
                                </div>
                            </div>
                            <div class="col s12" id="floorplan_panels_cube" style="gap:1vmin;">
                                <div class="row" style="gap:1vmin;">
                                    <div class="col s3">
                                        <div class="valign-wrapper btn-small but" id="sales_booth_panel_flag" onclick="toggle_sales_booth()">
                                            <span class="material-symbols-outlined">point_of_sale</span>&nbsp;Booth Sales
                                        </div>
                                    </div>
                                    <div class="col s3">
                                        <div class="valign-wrapper btn-small but" id="detail_layer_item_panel_flag" onclick="toggle_detail_item()">
                                            <span class="material-symbols-outlined">library_books</span>&nbsp;Item Details
                                        </div>
                                    </div>
                                    <div class="col s3">
                                        <div class="valign-wrapper btn-small but" id="style_layer_item_panel_flag" onclick="toggle_style_item()">
                                            <span class="material-symbols-outlined">palette</span>&nbsp;Item Style
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col s12">
                            <div class="h3" style="margin-bottom:0.5vmin;" onclick="$('.layer_cubes').toggle();">
                                Layers
                            </div>
                        </div>
                        <div class="col s12 layer_cubes" id="floorplan_base_image_cube" style="gap:1vmin;">

                        </div>
                        <div class="col s12 layer_cubes" id="floorplan_layers_cube" style="gap:1vmin;">

                        </div>
                    </div>
                </div>
            </div></div>`
            format_html = $(format_html)
            render_floorplan_selector(data.floorplans).insertAfter(format_html.find("#floorplan_control_panel"))
            get_rcb_now()
            get_user_floorplan()
            return format_html
        }
        function register_user_floorplan(floorplan_id,callback=null){
            swf_floorplan.floorplan_server({
                action:"REGISTER_USER_FLOORPLAN",
                floorplan_id:floorplan_id,
            })
            .done(function(current_user_count){
                if(current_user_count){
                    $.each(current_user_count,function(k,v){
                        if(v>0){
                            $(`[floorplan='${k}'] .floorplan_selector_user_count_container`).show()
                            $(`[floorplan='${k}'] .user_count`).html(v)
                        }else{
                            $(`[floorplan='${k}'] .floorplan_selector_user_count_container`).hide()
                            $(`[floorplan='${k}'] .user_count`).html("-")
                        }
                    })
                }
                if(typeof callback == "function"){
                    callback(current_user_count)
                }
            })
            // server({
            //     action:"REGISTER_USER_FLOORPLAN",
            //     floorplan_id:floorplan_id,
            // },function(current_user_count){
            //     if(current_user_count){
            //         $.each(current_user_count,function(k,v){
            //             if(v>0){
            //                 $(`[floorplan='${k}'] .floorplan_selector_user_count_container`).show()
            //                 $(`[floorplan='${k}'] .user_count`).html(v)
            //             }else{
            //                 $(`[floorplan='${k}'] .floorplan_selector_user_count_container`).hide()
            //                 $(`[floorplan='${k}'] .user_count`).html("-")
            //             }
            //         })
            //     }
            //     if(typeof callback == "function"){
            //         callback(current_user_count)
            //     }
            // })
        }
        function get_rcb_now(callback=null){
            let x = swf_floorplan.floorplan_server({
                action:'GET_RCB',
                rcb_event_id:swf_map.event_id,
            })
            .done(function(rcbs){
                $.each(rcbs,function(index,rcb){
                    let matches = swf_map.evaluate_logic_layer(`booth_id;EQ${rcb.booth_id}`,'booth')
                    if(matches.length>0){
                        let feature = swf_map.get_feature('booth',matches[0].id)
                        let new_feature_options = swf_map.evaluate_style({
                            layer_name:'booth',
                            id:feature.layer.attributes.data.id,
                            data:{status:rcb.booth_status}
                        })
                        let ok_style = true
                        if(feature.layer.attributes.data.feature_options_override){
                            if(Object.keys(feature.layer.attributes.data.feature_options_override).length>0){
                                ok_style = false
                            }
                        }
                        if(ok_style){
                            swf_map.style_feature(
                                feature.layer,
                                new_feature_options
                            )
                        }
                        feature.layer.attributes.data.feature_options = new_feature_options
                        feature.layer.attributes.data.status = rcb.booth_status
                        feature.layer.attributes.data.customer_name = rcb.customer_name
                        feature.layer.attributes.data.package_name = rcb.customer_name
                    }
                })
                if(typeof callback == 'function'){
                    callback()
                }
            })
        }
        function get_user_floorplan(callback=null){
            server({
                action:"GET_USER_COUNT_FLOORPLAN",
            },function(current_user_count){
                if(current_user_count){
                    
                    $.each(current_user_count,function(k,v){
                        if(k==swf_map.floorplan_id && v<2){
                            swf_map.enable_auto_save = true
                            // $('#floorplan_cp_cube').prepend(`<div class="col s12">
                            //     <div class="valign-wrapper btn-small but form_grid_toggler" onclick="swf_map.enable_auto_save=false;M.toast({'text':'Auto Save Disabled','classes':'green white-text'});" style="background-color:var(--color_alert);">
                            //         Disable Auto Save
                            //     </div>
                            // </div>`)
                        }
                        if(v>0){
                            $(`[floorplan='${k}'] .floorplan_selector_user_count_container`).show()
                            $(`[floorplan='${k}'] .user_count`).html(v)
                        }else{
                            $(`[floorplan='${k}'] .floorplan_selector_user_count_container`).hide()
                            $(`[floorplan='${k}'] .user_count`).html("-")
                        }
                    })
                }
                if(typeof callback == "function"){
                    callback(current_user_count)
                }
            })
        }
        function launch_control_panel(data){
            swf_map.add_panel({
                text:render_control_panel(data),
                position:"top right",
                id:"control_panel",
                duration:0,
            })
            server({
                action:"GET_EVENT_DETAILS"
            },function(event){
                if((event.reference) && $("#floorplan_url").length>0){
                    $("#floorplan_url").html(`<?= $GLOBALS['base_url'] ?>event/${event.reference}_floorplan`)
                    $("#floorplan_url").off("click")
                    $("#floorplan_url").on("click",function(){
                        if (navigator.clipboard && window.isSecureContext) {
                            copy_to_clipboard(`<?= $GLOBALS['base_url'] ?>event/${event.reference}_floorplan`);
                            return navigator.clipboard.writeText(`<?= $GLOBALS['base_url'] ?>event/${event.reference}_floorplan`);
                        }
                    })
                }
            })
        }
        function calc_booths_type(recent=true){
            let booths = swf_map.layers.booth.getLayers()
            if(booths.length>0){
                booths = booths.slice(-1)
                $.each(booths,function(k,v){
                    let booth = v.getLayers()[0]
                    booth.attributes.data.neighbor_type = get_booth_type(booth,false)
                })
            }
        }
        function toggle_form_grid(){
            if($(".form_grid_toggler").hasClass('active')){
                $(".form_grid_toggler").removeClass('active white-text blue')
                form_grid_disengage()
            }else{
                if(swf_map.active_target){
                    if(swf_map.active_target.attributes.data.layer == 'booth'){
                        $(".form_grid_toggler").addClass('active white-text blue')
                        form_grid_engage(swf_map.active_target)
                    }
                }
            }
        }
        function form_grid_disengage(){
            $("[zoom_mode='1']").hide()
            $("[zoom_mode='0']").show()
            swf_map.map.setMinZoom(null)
            swf_map.map.setMaxBounds(null)
            swf_map.show_layer('booth')
            swf_map.mode_disable()
            swf_map.remove_grid('booth_grid_0.1')
            swf_map.remove_grid('booth_grid_0.5')
            swf_map.remove_grid('booth_grid_1')
        }
        function form_grid_engage(item){
            let bounds = item.getBounds()
            swf_map.mode_disable()
            swf_map.map.fitBounds(bounds)
            swf_map.hide_layer('booth')
            swf_map.show_feature(item)
            swf_map.add_grid({
                x:bounds.getWest()-swf_map.tolerance,
                y:bounds.getNorth()+swf_map.tolerance,
                sx:bounds.getEast()+swf_map.tolerance,
                sy:bounds.getSouth()-swf_map.tolerance,
                dx:0,
                dy:0,
                grids:[0.1,0.5,1],
                name:"booth",
            });
            setTimeout(function(){
                $("[zoom_mode='1']").show()
                $("[zoom_mode='0']").hide()
                swf_map.map.setMaxBounds(bounds)
                swf_map.map.setMinZoom(swf_map.map.getZoom())
            },1000)
        }
        function get_booth_type(item,with_neighbor=true){
            let result = null
            let ok_return = false
            let ok_calc_neighbors = false
            if(item.attributes.data.layer == "booth"){
                if(item.attributes.data.lock_neighbor_type != 1){
                    let neighbor_layers_index = []
                    $.each(swf_map.layers,function(k,v){
                        if(v.attributes.data.accounted_for_neighbor){
                            neighbor_layers_index.push(v.attributes.data.name)
                        }
                    })
                    let neighbor_layers = swf_map.get_layers(neighbor_layers_index)
                    let side_neighbors = swf_map.get_neighbor_side({layer:item,layers:neighbor_layers})
                    neighbors = swf_map.get_neighbor({layer:item,layers:neighbor_layers})
                    let spaced = false
                    let adjusted_side_neighbors = []
                    $.each(side_neighbors,function(k,v){
                        adjusted_side_neighbors.push(v)
                    })
                    if(side_neighbors.length>2){
                        if(side_neighbors[0].length>0 && side_neighbors[side_neighbors.length-1].length>0){
                            adjusted_side_neighbors.push(side_neighbors[0])
                        }
                    }
                    $.each(adjusted_side_neighbors,function(k,v){
                        if(v.length>0){
                            if(result === null){
                                result = "peninsula"
                            }else if(result == "peninsula"){
                                if(spaced){
                                    result = "row"
                                }else{
                                    result = "corner"
                                }
                            }else if(result == "row"){
                                result = "corner"
                            }else if(result == "corner"){
                                result = "row_closed"
                            }
                            if(v.length>1){
                                if(result=="row"){
                                    result = "corner"
                                }else{
                                    if(spaced){
                                        result = "row"
                                    }else{
                                        result = "corner"
                                    }
                                }
                            }
                            spaced = false
                        }else{
                            spaced = true
                        }
                    })
                    if(result === null){
                        result = "island"
                    }
                    if(result == "row_closed"){
                        result = "row"
                    }
                    if(item.attributes.data.lock_neighbor_type!=1){
                        item.attributes.data.neighbor_type = result
                    }
                }else{
                    result = item.attributes.data.neighbor_type
                }
                ok_calc_neighbors = true
                ok_return = true
            }else{
                if(swf_map.layers[item.attributes.data.layer]){
                    if(swf_map.layers[item.attributes.data.layer].attributes.data.accounted_for_neighbor){
                        neighbors = swf_map.get_neighbor({layer:item,layers:swf_map.get_layers('booth')})
                        ok_calc_neighbors = true
                    }
                }
            }
            if(ok_calc_neighbors){
                if(with_neighbor){
                    if(item.attributes.data.neighbors){
                        if(item.attributes.data.neighbors.length>0){
                            $.each(item.attributes.data.neighbors,function(k,v){
                                let n_l = swf_map.get_feature(v[0],v[1])
                                if(n_l){
                                    get_booth_type(n_l.layer,false)
                                }
                            })
                        }
                    }
                }
                item.attributes.data.neighbors = []
                $.each(neighbors,function(k,v){
                    if(v.attributes.data.layer == "booth"){
                        item.attributes.data.neighbors.push([v.attributes.data.layer,v.attributes.data.id])
                        if(with_neighbor){
                            get_booth_type(v,false)
                        }
                    }
                })
            }
            if(ok_return){
                return result
            }
        }
        function load_item_dimension_from_form(layer_name,id){
            let shape = swf_map.get_feature(layer_name,id)
            if(!shape || !shape.layer || !shape.layer.attributes || !shape.layer.attributes.data){ return }
            let feature = shape.layer
            let data = feature.attributes.data
            let container = $(`[layer='${data.layer}'][item='${data.id}'] .dimension`)
            if(container.length==0){ return }
        
            function _num(v){
                if(v===undefined || v===null){ return null }
                let s = (''+v).trim().replace(',', '.')
                if(s===''){ return null }
                let n = parseFloat(s)
                return (isNaN(n) ? null : n)
            }
            function _norm360(deg){
                let d = (deg*1) % 360
                if(d<0){ d += 360 }
                return d
            }
            // Resize helper: scale feature to target width/height about its current center,
            // keeping rotation and preventing coordinate jumps.
            function _resize_feature_to_width_height(targetW, targetH){
                try{
                    if(!(targetW>0) || !(targetH>0)) return false;
                    if(typeof fp_resizeFeatureToWidthDepth === "function"){
                        fp_resizeFeatureToWidthDepth(feature, targetW, targetH);
                        return true;
                    }
                }catch(e){}
                return false;
            }

            // Collect inputs (do NOT pre-write into data before geometry ops)
            let w_in = _num(container.find(`[name=width]`).val())
            let h_in = _num(container.find(`[name=height]`).val()) // Depth field uses name="height"
            let r_in = _num(container.find(`[name=rotation]`).val())
            let red_in = _num(container.find(`[name=reduction]`).val())
            let floor_in = _num(container.find(`[name=floor]`).val())
            let ceil_in = _num(container.find(`[name=ceil]`).val())
            let elev_in = _num(container.find(`[name=elevation]`).val())
        
            let did_change = false
        
            // 1) resize (width/depth) first so rotation applies to the final geometry
            if(w_in!==null && h_in!==null && w_in>0 && h_in>0){
                if(_resize_feature_to_width_height(w_in,h_in)){
                    did_change = true
                }
            }
        
            // 2) rotate to target absolute rotation (UI input), using rotate_feature as delta-rotation
            if(r_in!==null){
                let target_rot = _norm360(r_in)
                let cur_rot = _norm360(_num(data.rotation) || 0)
                let delta = target_rot - cur_rot
                if(delta>180) delta -= 360
                if(delta<-180) delta += 360
                if(Math.abs(delta)>1e-9){
                    swf_map.rotate_feature(feature, delta)
                    data.rotation = target_rot
                    did_change = true
                }else{
                    data.rotation = target_rot
                }
            }
        
            // 3) other scalar fields
            if(red_in!==null){
                data.reduction = red_in
                if(!isNaN(data.area*1)){ data.surface = (data.area*1) - (red_in*1) }
                did_change = true
            }
            if(floor_in!==null){ data.floor = floor_in; did_change = true }
            if(ceil_in!==null){ data.ceil = ceil_in; did_change = true }
            if(elev_in!==null){ data.elevation = elev_in; did_change = true }
        
            // booth-only fields
            if(layer_name == "booth"){
                let nt = container.find(`[name=neighbor_type]`)
                if(nt.length>0 && nt.val()!=null){ data.neighbor_type = nt.val(); did_change = true }
                let lnt = container.find(`[name=lock_neighbor_type]`)
                if(lnt.length>0 && (lnt.val() || lnt.val()*1==0)){ data.lock_neighbor_type = lnt.val()*1; did_change = true }
            }
        
            // keep surface field in sync in the UI
            if(!isNaN(data.area*1)){
                let surf = (data.area*1) - (_num(data.reduction) ? (data.reduction*1) : 0)
                data.surface = surf
                if(container.find(`[name=surface]`).length>0){ container.find(`[name=surface]`).val((surf).toFixed(2)) }
            }
        
            if(did_change){
                // notify Toddoo floorplan listeners (same pattern used by rotateend handlers)
                try{
                    if(swf_map.params && swf_map.params.element && typeof swf_map.params.element.trigger == 'function'){
                        swf_map.params.element.trigger("swf_floorplan:change_feature",[data.layer,data.id])
                        swf_map.params.element.trigger("swf_floorplan:idle")
                    }
                }catch(e){}
                try{ if(typeof swf_map.update_minimap == 'function') swf_map.update_minimap() }catch(e){}
        
                // refresh inputs with normalized / computed values (no change-event)
                try{ load_dimension_to_form(data,$(`[layer='${data.layer}'][item='${data.id}']`)) }catch(e){}
            }
        }
        function render_layer_item(data,alias){
            let format_html = `<div class="row item" item="${data.id}" style="width:100%;gap:0;order:${100+$(`[layer='${data.layer}'].item_container`).length+1};">
                <div class="col s12 h3" style="display:flex;gap:0.4rem;flex-wrap:nowrap;cursor:pointer;">
                    <div class="valign-wrapper" style="flex-grow:0;flex-shrink:0;width: 1.5rem;justify-content: center;outline: 1px solid var(--color_text_dark);border-radius: 0.2rem;" onclick="launch_detail_layer_item('${data.layer}','${data.id}',1);"><span class="material-symbols-outlined">library_books</span></div>
                    <div class="valign-wrapper visibility" style="flex-grow:0;flex-shrink:0;width: 1.5rem;justify-content: center;outline: 1px solid var(--color_text_dark);border-radius: 0.2rem;" onclick="$(this).parent().find('.visibility').toggle();swf_map.hide_feature(swf_map.get_feature('${data.layer}','${data.id}').layer);"><span class="material-symbols-outlined">visibility</span></div>
                    <div class="valign-wrapper visibility" style="display:none;flex-grow:0;flex-shrink:0;width: 1.5rem;justify-content: center;outline: 1px solid var(--color_text_dark);border-radius: 0.2rem;" onclick="$(this).parent().find('.visibility').toggle();swf_map.show_feature(swf_map.get_feature('${data.layer}','${data.id}').layer);"><span class="material-symbols-outlined">visibility_off</span></div>
                    <div class="valign-wrapper" style="flex-grow:0;flex-shrink:0;width: 1.5rem;justify-content: center;outline: 1px solid var(--color_text_dark);border-radius: 0.2rem;" onclick="launch_style_layer_item('${data.layer}','${data.id}',1);"><span class="material-symbols-outlined">palette</span></div>
                    <div class="valign-wrapper" style="flex-grow:0;flex-shrink:0;width: 1.5rem;justify-content: center;outline: 1px solid var(--color_text_dark);border-radius: 0.2rem;" onclick="swf_map.zoom_to_feature('${data.layer}','${data.id}');"><span class="material-symbols-outlined">search</span></div>
                    <div class="valign-wrapper highlight" style="flex-grow:0;flex-shrink:0;width: 1.5rem;justify-content: center;outline: 1px solid var(--color_text_dark);border-radius: 0.2rem;" onclick="$(this).parent().find('.highlight').toggle();swf_map.highlight_feature('${data.layer}','${data.id}');$(this).parents('[item]').eq(0).css('order',($(this).parents('[item]').eq(0).css('order')*1)-100);"><span class="material-symbols-outlined">format_ink_highlighter</span></div>
                    <div class="valign-wrapper highlight" style="display:none;flex-grow:0;flex-shrink:0;width: 1.5rem;justify-content: center;outline: 1px solid var(--color_text_dark);border-radius: 0.2rem;background-color:var(--color_1);color:var(--color_8);" onclick="$(this).parent().find('.highlight').toggle();swf_map.unhighlight_feature('${data.layer}','${data.id}');$(this).parents('[item]').eq(0).css('order',($(this).parents('[item]').eq(0).css('order')*1)+100);"><span class="material-symbols-outlined">ink_highlighter</span></div>
                    <div class="valign-wrapper" style="flex:1 1 auto;text-overflow:ellipsis;white-space:nowrap;overflow:hidden;padding-left:1rem;">${alias}</div>
                    <div class="valign-wrapper" style="flex-grow:0;flex-shrink:0;" onclick="$(this).parent().parent().remove();swf_map.remove_feature(swf_map.get_feature('${data.layer}','${data.id}').layer);"><span class="material-symbols-outlined">close</span></div>
                </div>
            </div>`
            format_html = $(format_html)
            $(format_html).data("item",data)
            if($(`[layer='${data.layer}'] [item=${data.id}]`).length==0){
                $(`[layer='${data.layer}'].item_container`).append(format_html)
                $(format_html).find(`[item='${data.id}'].toggler`).on("click",function(){
                    let tho = $(this)
                    $(`[item='${data.id}'].${tho.attr("toggler_target")}`).toggle()
                })
                $(format_html).find(`[item='${data.id}'].dimension [name='reduction']`).on("change",function(){
                    let tho = $(this)
                    let valx = 0
                    if(tho.val()){
                        valx = tho.val()
                    }
                    data.surface = data.area - valx
                    $(`[item='${data.id}'].dimension [name='surface']`).val(data.surface)
                })
            }
            return format_html
        }
        var draw_mode_button = {
            "point":function(onclick=""){
                return `<div shape_type="point" class="btn-small but" style="width:fit-content" onclick="${onclick}">
                    <span class="material-symbols-outlined">explore_nearby</span>&nbsp;Point
                </div>`
            },
            "line":function(onclick=""){
                return `<div shape_type="line" class="btn-small but" style="width:fit-content" onclick="${onclick}">
                    <span class="material-symbols-outlined">timeline</span>&nbsp;Line
                </div>`
            },
            "rectangle":function(onclick=""){
                return `<div shape_type="rectangle" class="btn-small but" style="width:fit-content" onclick="${onclick}">
                    <span class="material-symbols-outlined">crop_square</span>&nbsp;Rectangle
                </div>`
            },
            "polygon":function(onclick=""){
                return `<div shape_type="polygon" class="btn-small but" style="width:fit-content" onclick="${onclick}">
                    <span class="material-symbols-outlined">extension</span>&nbsp;Polygon
                </div>`
            },
            "evenpolygon":function(onclick=""){
                return `<div shape_type="evenpolygon" class="btn-small but" style="width:fit-content" onclick="${onclick}">
                    <span class="material-symbols-outlined">hexagon</span>&nbsp;Regular
                </div>`
            },
            "polycircle":function(onclick=""){
                return `<div shape_type="polycircle" class="btn-small but" style="width:fit-content" onclick="${onclick}">
                    <span class="material-symbols-outlined">circle</span>&nbsp;Circle
                </div>`
            },
            "clipcircle":function(onclick=""){
                return `<div shape_type="clipcircle" class="btn-small but" style="width:fit-content" onclick="${onclick}">
                    <span class="material-symbols-outlined">incomplete_circle</span>&nbsp;Clipped Circle
                </div>`
            },
            "image":function(onclick=""){
                return `<div shape_type="image" class="btn-small but" style="width:fit-content" onclick="${onclick}">
                    <span class="material-symbols-outlined">image</span>&nbsp;Image
                </div>`
            }
        }
        function evaluate_draw_mode(name,draw_mode){
            let add_feature_html = `<div class="btn-small but" style="width:fit-content" onclick="launch_style_layer('${name}',1);">
                <span class="material-symbols-outlined">palette</span>&nbsp;Style
            </div>
            <div class="btn-small but" style="width:fit-content" onclick="upload_layer_from_svg('${name}');">
                <span class="material-symbols-outlined">publish</span>&nbsp;Import from SVG
            </div>`
            let additional_input_html = ''
            let onclick_function = ``
            $.each(draw_mode,function(k,v){
                switch(v){
                    case "point":
                        add_feature_html += draw_mode_button["point"](`$(this).parents('[layer]').eq(0).find('.extra_input_container').hide();swf_map.draw({layer_name:'${name}',type:'point',continuous:true,})`)
                    break;
                    case "line":
                        add_feature_html += draw_mode_button["line"](`$(this).parents('[layer]').eq(0).find('.extra_input_container').hide();swf_map.draw({layer_name:'${name}',type:'line',continuous:true,});`)
                    break;
                    case "rectangle":
                        add_feature_html += draw_mode_button["rectangle"](`$(this).parents('[layer]').eq(0).find('.extra_input_container').hide();swf_map.draw({layer_name:'${name}',type:'rectangle',continuous:true,});`)
                    break;
                    case "polygon":
                        add_feature_html += draw_mode_button["polygon"](`$(this).parents('[layer]').eq(0).find('.extra_input_container').hide();swf_map.draw({layer_name:'${name}',type:'polygon',continuous:true,});`)
                    break;
                    case "evenpolygon":
                        // old code
                        // add_feature_html += draw_mode_button["evenpolygon"](`$(this).parents('[layer]').eq(0).find('.extra_input_container').hide();$(this).parents('[layer]').eq(0).find('.sides_container').show();swf_map.draw({layer_name:'${name}',type:'evenpolygon',sides:$(this).parents('.layer_item').find('.draw_n').val(),continuous:true,});`)
                        // additional_input_html += `<div class="col s12 valign-wrapper sides_container extra_input_container" style="display:none">
                        //     <div class="valign-wrapper" style="flex-grow:1">
                        //         Sides
                        //     </div>
                        //     <div style="width:50%;">
                        //         <input type="number" step="1" min="3" class="browser-default draw_n" value="5" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                        //     </div>
                        // </div>`

                       add_feature_html += draw_mode_button["evenpolygon"](`
                            (function hexagonHandler() {

                            const $layer = $(this).closest('[layer]');
                            const $layerItem = $(this).closest('.layer_item');

                            // Hide all other inputs, show sides input
                            $layer.find('.extra_input_container').hide();
                            $layer.find('.sides_container').show();

                            // Get current sides value
                            const sides = parseInt($layerItem.find('.hexagon').val(), 10) || 3;

                            const $input = $layerItem.find('.hexagon');
                            if (!$input.data('bound')) {
                                $input.on('input', function () {
                                    // When input changes, re-run this same function
                                    hexagonHandler.call($input[0]);
                                });
                                $input.data('bound', true);
                            }

                            // Reset current drawing before re-drawing
                            if (swf_map.map && swf_map.map.pm.globalDrawModeEnabled()) {
                                swf_map.map.pm.disableDraw();
                            }

                            // Draw polygon
                            swf_map.draw({
                                layer_name: '${name}',
                                type: 'evenpolygon',
                                sides,
                                continuous: true
                            });
                        }).call(this);`);

                        additional_input_html += `
                        <div class="col s12 valign-wrapper sides_container extra_input_container" style="display:none">
                            <div class="valign-wrapper" style="flex-grow:1">
                                Sides
                            </div>
                            <div style="width:50%;">
                                <input
                                    type="number"
                                    step="1"
                                    min="3"
                                    value="6"
                                    class="browser-default draw_n hexagon"
                                    style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;"
                                >
                            </div>
                        </div>
                        `;
                    break;
                    case "polycircle":
                        add_feature_html += draw_mode_button["polycircle"](`$(this).parents('[layer]').eq(0).find('.extra_input_container').hide();swf_map.draw({layer_name:'${name}',type:'polycircle',continuous:true,});`)
                    break;
                    case "clipcircle":
                        add_feature_html += draw_mode_button["clipcircle"](`$(this).parents('[layer]').eq(0).find('.extra_input_container').hide();$(this).parents('[layer]').eq(0).find('.degree_container').show();swf_map.draw({layer_name:'${name}',type:'clipcircle',start_degree:$(this).parents('.layer_item').find('.draw_start_degree').val(),end_degree:$(this).parents('.layer_item').find('.draw_end_degree').val(),continuous:true,});`)
                        additional_input_html += `<div class="col s12 valign-wrapper degree_container extra_input_container" style="display:none">
                            <div class="valign-wrapper" style="flex-grow:1">
                                Start Angle
                            </div>
                            <div style="width:50%;">
                                <input type="number" step="0.01" class="browser-default draw_start_degree" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;" value="315">
                            </div>
                        </div>
                        <div class="col s12 valign-wrapper degree_container extra_input_container" style="display:none">
                            <div class="valign-wrapper" style="flex-grow:1">
                                End Angle
                            </div>
                            <div style="width:50%;">
                                <input type="number" step="0.01" class="browser-default draw_end_degree" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;" value="45">
                            </div>
                        </div>`
                    break;
                    case "image":
                        add_feature_html += draw_mode_button["image"](`$(this).parents('[layer]').eq(0).find('.extra_input_container').hide();$(this).parents('[layer]').eq(0).find('.image_container').show();`)
                        additional_input_html += `<div class="col s12 valign-wrapper image_container extra_input_container" style="display:none;margin:1vh 0;">
                            <div class="draw_image" style="height:400px;width:100%;background-size:contain;background-position:center;background-repeat:no-repeat;"></div>
                        </div>
                        <div class="col s12 valign-wrapper image_container extra_input_container" style="display:none;flex-wrap:wrap;gap:0.25rem;">
                            <div class="but" style="width:100%;flex-grow:1;flex-shrink:0;" onclick="upload_base_image($(this))">Upload New Image</div>
                            <div class="but" style="width:100%;flex-grow:1;flex-shrink:0;" onclick="set_image_overlay()">Set Image</div>
                            <div class="but" style="width:100%;flex-grow:1;flex-shrink:0;" onclick="draw_image_overlay_frame('${name}')">Draw New Image Frame</div>
                        </div>`
                    break;
                }
            })
            if(additional_input_html != ""){
                additional_input_html = `<div class="row" style="gap:0 1rem;">${additional_input_html}</div>`
            }
            if(add_feature_html!=""){
                add_feature_html = `<div class="col s12 draw layer_draw" layer="${name}" style="margin-bottom:1rem;">
                    <div class="col s12" style="padding-bottom:0.5rem;margin-bottom:0.5rem;border-bottom:1px solid black;">
                    </div>
                    <div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
                        ${add_feature_html}
                    </div>
                    ${additional_input_html}
                </div>`
            }
            return add_feature_html
        }
        function draw_image_overlay_frame(layer_name){
            swf_map.draw({
                layer_name:layer_name,
                type:'rectangle',
                image:$(`[layer='${layer_name}'] .draw_image`).data('real_image'),
                callback:function(l,id){
                    let f = swf_map.get_feature(l,id).layer
                    swf_map.style_feature(f,{
                        fillOpacity:0,
                        weight:0,
                        color:'#0000FF',
                    })
                    f.attributes.data.edit = false
                    f.attributes.data.feature_options.label = false
                    swf_map.select_feature(l,id)
                    setTimeout(function(){
                        set_image_overlay({layer:f})
                    },1000)
                }
            })
        }
        function calc_order(key,layer_name,elements){
            let layers = elements.sortby('order')
            let address = {
                "bb":null,
                "b":null,
                "m":null,
                "a":null,
                "aa":null,
            }
            // let me = null
            layers.each(function(k,v){
                let tho = $(v)
                let is_me = false
                if(tho.attr(key) == layer_name){
                    address["m"] = k
                    is_me = true
                }
                if(address["m"] === null){
                    if(!is_me){
                        address["bb"] = address["b"]
                        address["b"] = k
                    }
                }else{
                    if(!is_me){
                        if(address["aa"] === null && address["a"] !== null){
                            address["aa"] = k
                        }
                        if(address["a"] === null){
                            address["a"] = k
                        }
                    }
                }
            })
            let l = {
                a:layers.eq(address["a"]),
                b:layers.eq(address["b"]),
            }
            if(address["a"] === null){
                address["a"] = address["m"]
                address["aa"] = address["m"]
            }
            if(address["aa"] === null){
                address["aa"] = address["a"]
            }
            if(address["b"] === null){
                address["b"] = address["m"]
                address["bb"] = address["m"]
            }
            if(address["bb"] === null){
                address["bb"] = address["b"]
            }
            $.each(address,function(k,v){
                address[k] = layers.eq(v).css("order")*1
            })
            let order = {
                a:Math.floor((address["m"]+address["a"])/2),
                aa:Math.floor((address["aa"]+address["a"])/2),
                b:Math.ceil((address["m"]+address["b"])/2),
                bb:Math.ceil((address["bb"]+address["b"])/2),
            }
            let result = {
                o:order,
                l:l,
            }
            return result
        }
        function bring_layer_forward(layer_name){
            let data = calc_order('layer',layer_name,$("#floorplan_layers_cube>div"))
            if(layer_name == "booth"){
                if(data.l.a){
                    data.l.a.css({"order":data.o.b})
                    swf_map.order_layer(data.l.a.attr("layer"),data.o.b)
                }
            }else{
                if(data.o.aa == data.l.a.css("order")){
                    data.o.aa = Math.floor((data.o.aa+1000)/1000)*1000
                }
                $(`#floorplan_layers_cube>div[layer='${layer_name}']`).css({"order":data.o.aa})
                swf_map.order_layer(layer_name,data.o.aa)
            }
        }
        function bring_layer_backward(layer_name){
            let data = calc_order('layer',layer_name,$("#floorplan_layers_cube>div"))
            if(layer_name == "booth"){
                if(data.l.b){
                    data.l.b.css({"order":data.o.a})
                    swf_map.order_layer(data.l.b.attr("layer"),data.o.a)
                }
            }else{
                if(data.o.bb == data.l.b.css("order")){
                    data.o.bb = Math.ceil((1000 + data.o.bb)/2)
                }
                $(`#floorplan_layers_cube>div[layer='${layer_name}']`).css({"order":data.o.bb})
                swf_map.order_layer(layer_name,data.o.bb)
            }
        }
        /// asdas
        function load_base_image_layer(){
            $("#floorplan_base_image_cube>[layer='swf_base_image'] .base_image_image").data('real_image',swf_map.base_image.base.attributes.data.image)
            $("#floorplan_base_image_cube>[layer='swf_base_image'] .base_image_image").css({
                "background-image":`url('${swf_map.base_image.base.attributes.data.image}')`,
                "background-size":`contain`,
                "background-position":`center`,
                "background-repeat":`no-repeat`,
            })
            $.each(["x","y","width","height","rotation"],function(k,v){
                $(`#floorplan_base_image_cube>[layer='swf_base_image'] [name='base_image_${v}']`).val(swf_map.base_image.base.attributes.data[v])
            })
            $(`#floorplan_base_image_cube>[layer='swf_base_image'] [name='base_image_resize']`).val(swf_map.base_image.base.attributes.data.resize*100)
        }
        function render_base_image_layer(){
            let format_html = `<div class="row" layer="swf_base_image" style="gap:1vmin;order:1000" zoom_mode="0">
                    <div class="col s12 h3" style="display:flex;gap:1rem;flex-wrap:wrap;cursor:pointer;padding:1vh;border:1px solid black;border-radius:1vh;">
                    <div class="valign-wrapper on" style="flex-grow:0;flex-shrink:0;" onclick="$(this).siblings('.off').toggle();$(this).toggle();swf_map.base_image.base.removeFrom(swf_map.map);"><span class="material-symbols-outlined">visibility</span></div>
                    <div class="valign-wrapper off" style="flex-grow:0;flex-shrink:0;display:none;" onclick="$(this).siblings('.on').toggle();$(this).toggle();swf_map.base_image.base.addTo(swf_map.map);"><span class="material-symbols-outlined">visibility_off</span></div>
                    <div class="valign-wrapper toggler layer_name" layer="swf_base_image" toggler_target="layer_item" style="flex-grow:1" onclick="$(this).siblings('.up,.down').toggle();">Base Image</div>
                    <div class="valign-wrapper down toggler" layer="swf_base_image" toggler_target="layer_item" style="padding-right:0.5rem;flex-grow:0;flex-shrink:0;transform-origin:center center;transform:rotate(0deg);transition:transform .5s" onclick="$(this).siblings('.up').toggle();$(this).toggle();"><span class="material-symbols-outlined">arrow_drop_down</span></div>
                    <div class="valign-wrapper up toggler" layer="swf_base_image" toggler_target="layer_item" style="display:none;padding-right:0.5rem;flex-grow:0;flex-shrink:0;transform-origin:center center;transform:rotate(0deg);transition:transform .5s" onclick="$(this).siblings('.down').toggle();$(this).toggle();"><span class="material-symbols-outlined">arrow_drop_up</span></div>
                </div>
                <div class="col s12 layer_item" layer="swf_base_image" style="padding:1vh;border:1px solid black;border-radius:1vh;display:none;">
                    <div class="row" style="gap:0.5rem 1rem;">
                        <div class="col s12 base_image_image" style="height:400px;"></div>
                        <div class="col s6 valign-wrapper">
                            <div class="valign-wrapper" style="flex-grow:1">
                                X
                            </div>
                            <div style="width:60px;">
                                <input type="number" class="browser-default" name="base_image_x" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;" value="0">
                            </div>
                        </div>
                        <div class="col s6 valign-wrapper">
                            <div class="valign-wrapper" style="flex-grow:1">
                                Y
                            </div>
                            <div style="width:60px;">
                                <input type="number" class="browser-default" name="base_image_y" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;" value="${swf_map.params.height}">
                            </div>
                        </div>
                        <div class="col s6 valign-wrapper">
                            <div class="valign-wrapper" style="flex-grow:1">
                                Width&nbsp;<i>(in meter)</i>
                            </div>
                            <div style="width:60px;">
                                <input type="number" class="browser-default" name="base_image_width" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;" value="${swf_map.params.width}">
                            </div>
                        </div>
                        <div class="col s6 valign-wrapper">
                            <div class="valign-wrapper" style="flex-grow:1">
                                Length&nbsp;<i>(in meter)</i>
                            </div>
                            <div style="width:60px;">
                                <input type="number" class="browser-default" name="base_image_height" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;" value="${swf_map.params.height}">
                            </div>
                        </div>
                        <div class="col s6 valign-wrapper">
                            <div class="valign-wrapper" style="flex-grow:1">
                                Rotation
                            </div>
                            <div style="width:60px;">
                                <input type="number" class="browser-default" name="base_image_rotation" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;" value="0">
                            </div>
                        </div>
                        <div class="col s6 valign-wrapper">
                            <div class="valign-wrapper" style="flex-grow:1">
                                Quality
                            </div>
                            <div style="width:60px;">
                                <input type="number" step="0.1" class="browser-default" name="base_image_resize" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;" value="100">
                            </div>
                        </div>
                        <div class="col s12 but" onclick="upload_base_image()">Upload New Image</div>
                        <div class="col s12 but" onclick="draw_base_image_position_helper()">Get Dimension From Rectangle</div>
                        <div class="col s12 but" onclick="transform_base_image()">Apply Transformation</div>
                        <div class="col s12 but" onclick="set_base_image()">Set Image</div>
                    </div>
                </div>
            </div>`
            format_html = $(format_html)
            if($(`[layer='swf_base_image']`).length==0){
                $(format_html).find(`[layer='swf_base_image'].toggler`).on("click",function(){
                    let tho = $(this)
                    $(`[layer='swf_base_image'].${tho.attr("toggler_target")}`).toggle()
                })
            }
            return format_html
        }
        function set_solid_base_image(){
            let dim = {
                rotation:$(`[layer='swf_base_image'] [name='base_image_rotation']`).val()*1,
                width:$(`[layer='swf_base_image'] [name='base_image_width']`).val()*1,
                height:$(`[layer='swf_base_image'] [name='base_image_height']`).val()*1,
                x:$(`[layer='swf_base_image'] [name='base_image_x']`).val()*1,
                y:$(`[layer='swf_base_image'] [name='base_image_y']`).val()*1,
            }
            let image = swf_floorplan.render_solid_image({
                width:dim.width,
                height:dim.height,
                color:"#ff0000",
            })
            swf_map.add_base_image({
                image:image,
                x:dim.x,
                y:dim.y,
                width:dim.width,
                height:dim.height,
                rotation:dim.rotation,
                resize:1,
                name:"solid_color",
            })
        }
        function set_base_image(){
            let dim = {
                rotation:$(`[layer='swf_base_image'] [name='base_image_rotation']`).val()*1,
                width:$(`[layer='swf_base_image'] [name='base_image_width']`).val()*1,
                height:$(`[layer='swf_base_image'] [name='base_image_height']`).val()*1,
                x:$(`[layer='swf_base_image'] [name='base_image_x']`).val()*1,
                y:$(`[layer='swf_base_image'] [name='base_image_y']`).val()*1,
                resize:$(`[layer='swf_base_image'] [name='base_image_resize']`).val()*1,
            }
            swf_map.add_base_image({
                image:$(".base_image_image").data('real_image'),
                x:dim.x,
                y:dim.y,
                width:dim.width,
                height:dim.height,
                rotation:dim.rotation,
                resize:dim.resize/100,
                target:[
                    [dim.x,dim.y],
                    [dim.x+dim.width,dim.y],
                    [dim.x+dim.width,dim.y-dim.height],
                    [dim.x,dim.y-dim.height],
                ],
            })
            $.each(swf_map.grids,function(k,v){
                swf_map.remove_grid(k)
            })
            swf_map.add_grid({
                grids:swf_map.params.grids,
                x:0,
                y:dim.height,
                sx:dim.width,
                sy:0,
                dx:swf_map.params.grid_x,
                dy:swf_map.params.grid_y,
            })
        }
        function set_image_overlay(params={}){
            let default_params = {
                layer:null,
                data:null,
            }
            params = {...default_params,params}
            let draw_image_helper = params.layer
            let draw_image_data = params.data
            if(draw_image_helper===null){
                draw_image_helper = swf_map.active_target
            }
            let layer_name = draw_image_helper.attributes.data.layer
            if(swf_map.layers[layer_name]){
                let layer = swf_map.layers[layer_name]
                if(layer.attributes.data.draw_mode.includes('image') || true){
                    let pt0 = draw_image_helper.getLatLngs()[0][0]
                    let pt1 = draw_image_helper.getLatLngs()[0][1]
                    let ptn = draw_image_helper.getLatLngs()[0][draw_image_helper.getLatLngs()[0].length-1]
                    let dim = {
                        rotation:draw_image_helper.attributes.data.rotation,
                        height:swf_geom.calc_distance([[pt0.lng,pt0.lat],[pt1.lng,pt1.lat]]),
                        width:swf_geom.calc_distance([[ptn.lng,ptn.lat],[pt0.lng,pt0.lat]]),
                        resize:100,
                    }
                    dim.x = draw_image_helper.warp_util.target_bounds.c[0] - (dim.width/2)
                    dim.y = draw_image_helper.warp_util.target_bounds.c[1] + (dim.height/2)
                    if(draw_image_data === null){
                       draw_image_data = {
                           name:layer_name+"_"+draw_image_helper.attributes.data.id,
                           image:$(`[layer='${layer_name}'] .draw_image`).data('real_image'),
                           x:dim.x,
                           y:dim.y,
                           width:dim.width,
                           height:dim.height,
                           rotation:dim.rotation,
                           resize:dim.resize/100,
                       }
                    }
                    draw_image_helper.attributes.data.image = {...draw_image_data}
                    swf_map.add_base_image(draw_image_data)
                }
            }
        }
        function transform_base_image(){
            let dim = {
                rotation:$(`[layer='swf_base_image'] [name='base_image_rotation']`).val()*1,
                width:$(`[layer='swf_base_image'] [name='base_image_width']`).val()*1,
                height:$(`[layer='swf_base_image'] [name='base_image_height']`).val()*1,
                x:$(`[layer='swf_base_image'] [name='base_image_x']`).val()*1,
                y:$(`[layer='swf_base_image'] [name='base_image_y']`).val()*1,
            }
            let params = {
                image:$(".base_image_image").data('real_image'),
                rotation:dim.rotation,
                width:dim.width,
                height:dim.height,
                resize:$(`[layer='swf_base_image'] [name='base_image_resize']`).val()/100,
                callback:function(data){
                    let warp_util = new swf_geom({
                        source:[
                            [dim.x,dim.y],
                            [dim.x+dim.width,dim.y],
                            [dim.x+dim.width,dim.y-dim.height],
                            [dim.x,dim.y-dim.height],
                        ],
                        buffer:true,
                    })
                    warp_util.rotate_shape({shape:"source",angle:dim.rotation})
                    $(".base_image_image").css({'background-image':`url('${data.image}')`})
                },
            }
            swf_map.transform_image(params)
        }
        function draw_base_image_position_helper(){
            draw_image_position_helper(function(layer_name,id){
                setTimeout(function(){
                    let l = swf_map.get_feature(layer_name,id)
                    $.each(["x","y","width","height"],function(k,v){
                        if($(`[layer='swf_base_image'] [name='base_image_${v}']`).length>0){
                            $(`[layer='swf_base_image'] [name='base_image_${v}']`).val((Math.round(l.layer.attributes.data[v]*100)/100).toFixed(2))
                        }
                    })
                    setTimeout(function(){
                        swf_map.remove_feature(l.layer)
                    },1000)
                },1000)
            })
        }
        function draw_image_position_helper(callback){
            swf_map.draw({layer_name:"draw",type:"rectangle",callback:callback})
        }
        function upload_base_image(element=null){
            swf_map.add_image_file(function(image){
                if(element===null){
                    $(`[layer='swf_base_image'] .base_image_image`).data('real_image',image)
                    $(`[layer='swf_base_image'] .base_image_image`).css({
                        "background-image":`url('${image}')`
                    })
                }else{
                    element.parents('[layer]').find('.draw_image').data('real_image',image)
                    element.parents('[layer]').find('.draw_image').css({
                        "background-image":`url('${image}')`
                    })
                }
            })
        }
        function upload_layer_from_svg(layer_name){
            swf_map.add_image_file(function(svg_params){
                swf_map.svg_to_layer({
                    ...svg_params,
                    layer_name:layer_name,
                })
            },'svg',true)
        }
        function remove_layer_from_floorplan(element,id){
            element.parent().parent().slideUp();
            server({
                action:"DELETE_FLOORPLAN_LAYER",
                layer_id:id,
            },function(response){
                server_save_all(function(a){
                    element.parent().parent().remove();
                    swf_map.remove_layer(id)
                })
            })
        }
        function render_layer(data,alias){
            let delete_button = ""
            if(data.delete){
                delete_button = `<div class="valign-wrapper" style="flex-grow:0;flex-shrink:0;" onclick="remove_layer_from_floorplan($(this),'${data.name}')"><span class="material-symbols-outlined">close</span></div>`
            }
            let edit_button = ''
            if(data.name != "booth"){
                edit_button = `<div class="valign-wrapper" style="flex-grow:0;flex-shrink:0;" onclick="launch_layer_detail('${data.name}',false)"><span class="material-symbols-outlined">edit</span></div>`
            }
            let add_feature_html = ""
            if(data.edit){
                add_feature_html = evaluate_draw_mode(data.name,data.draw_mode)
                if(add_feature_html != ""){
                    add_feature_html = `<div class="col s12 h3 toggler" toggler_target="draw" style="display:flex;gap:1rem">
                        <div class="valign-wrapper">
                            <span class="material-symbols-outlined">design_services</span>
                        </div>
                        <div class="valign-wrapper">
                            Draw
                        </div>
                    </div>
                    ${add_feature_html}`
                }
            }
            let format_html = `<div class="row" layer="${data.name}" style="gap:1vmin;order:${data.order}" ${data.name=='booth'?'zoom_mode="0"':''}>
                <div class="col s12 h3" style="display:flex;flex-wrap:nowrap;gap:1rem;cursor:pointer;padding:1vh;border:1px solid black;border-radius:1vh;">
                    <div class="valign-wrapper on" style="flex-grow:0;flex-shrink:0;" onclick="$(this).siblings('.off').toggle();$(this).toggle();swf_map.hide_layer('${data.name}');"><span class="material-symbols-outlined">visibility</span></div>
                    <div class="valign-wrapper off" style="flex-grow:0;flex-shrink:0;display:none;" onclick="$(this).siblings('.on').toggle();$(this).toggle();swf_map.show_layer('${data.name}');"><span class="material-symbols-outlined">visibility_off</span></div>
                    <div style="height:100%">
                        <div class="valign-wrapper" style="50%" onclick="bring_layer_backward('${data.name}')">
                            <span class="material-symbols-outlined">keyboard_arrow_up</span>
                        </div>
                        <div class="valign-wrapper" style="50%" onclick="bring_layer_forward('${data.name}')">
                            <span class="material-symbols-outlined">keyboard_arrow_down</span>
                        </div>
                    </div>
                    <div class="valign-wrapper toggler layer_name" layer="${data.name}" toggler_target="layer_item" style="flex:1 1 auto;white-space:nowrap;text-overflow:ellipsis;overflow:hidden;" onclick="$(this).siblings('.up,.down').toggle();">${alias}</div>
                    ${edit_button}
                    ${delete_button}
                    <div class="valign-wrapper down toggler" layer="${data.name}" toggler_target="layer_item" style="padding-right:0.5rem;flex-grow:0;flex-shrink:0;transform-origin:center center;transform:rotate(0deg);transition:transform .5s" onclick="$(this).siblings('.up').toggle();$(this).toggle();"><span class="material-symbols-outlined">arrow_drop_down</span></div>
                    <div class="valign-wrapper up toggler" layer="${data.name}" toggler_target="layer_item" style="display:none;padding-right:0.5rem;flex-grow:0;flex-shrink:0;transform-origin:center center;transform:rotate(0deg);transition:transform .5s" onclick="$(this).siblings('.down').toggle();$(this).toggle();"><span class="material-symbols-outlined">arrow_drop_up</span></div>
                </div>
                <div class="col s12 layer_item" layer="${data.name}" style="padding:1vh;border:1px solid black;border-radius:1vh;display:none;">
                    <div class="row" style="gap:0">
                        <div class="col s12 h3 toggler" layer="${data.name}" toggler_target="summary" style="display:flex;gap:1rem">
                            <div class="valign-wrapper">
                                <span class="material-symbols-outlined">analytics</span>
                            </div>
                            <div class="valign-wrapper">
                                Summary
                            </div>
                        </div>
                        <div class="col s12 summary" layer="${data.name}" style="display:none;">
                            <div class="col s12" style="padding-bottom:0.5rem;margin-bottom:0.5rem;border-bottom:1px solid black;">
                            </div>
                            <div class="row" style="gap:0 1rem;margin-bottom:1rem;">
                                <div class="col s6 valign-wrapper">
                                    <div class="valign-wrapper" style="flex-grow:1">
                                        Count
                                    </div>
                                    <div style="width:60px;">
                                        <input type="number" class="browser-default" name="layer_count" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;" readonly>
                                    </div>
                                </div>
                                <div class="col s6 valign-wrapper">
                                    <div class="valign-wrapper" style="flex-grow:1">
                                        &Sigma; Area
                                    </div>
                                    <div style="width:60px;">
                                        <input type="number" class="browser-default" name="layer_sum_area" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;" readonly>
                                    </div>
                                </div>
                                <div class="col s6 valign-wrapper">
                                    <div class="valign-wrapper" style="flex-grow:1">
                                        &Sigma; Reduction
                                    </div>
                                    <div style="width:60px;">
                                        <input type="number" class="browser-default" name="layer_sum_reduction" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;" readonly>
                                    </div>
                                </div>
                                <div class="col s6 valign-wrapper">
                                    <div class="valign-wrapper" style="flex-grow:1">
                                        &Sigma; Surface
                                    </div>
                                    <div style="width:60px;">
                                        <input type="number" class="browser-default" name="layer_sum_surface" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;" readonly>
                                    </div>
                                </div>
                            </div>
                        </div>
                        ${add_feature_html}
                        <div class="col s12 h3 toggler" layer="${data.name}" toggler_target="items" style="display:flex;gap:1rem;">
                            <div class="valign-wrapper">
                                <span class="material-symbols-outlined">shapes</span>
                            </div>
                            <div class="valign-wrapper">
                                Items
                            </div>
                        </div>
                        <div class="col s12 items row" layer="${data.name}" style="display:none;gap:0;">
                            <div class="col s12" style="padding-bottom:0.5rem;margin-bottom:0.5rem;border-bottom:1px solid black;">
                            </div>
                            <div class="col s12 item_container" layer="${data.name}" style="display:flex;flex-wrap:wrap;gap:0.5rem 0">
                            </div>
                        </div>
                    </div>
                </div>
            </div>`
            format_html = $(format_html)
            $(format_html).data("layer",swf_map.layers[data.name].attributes.data)
            if($(`[layer='${data.name}']`).length==0){
                $(format_html).find(`[layer='${data.name}'].toggler`).on("click",function(){
                    let tho = $(this)
                    $(`[layer='${data.name}'].${tho.attr("toggler_target")}`).toggle()
                })
            }
            return format_html
        }
        function set_draw_mode_layer_detail(element){
            if(element.hasClass('draw_mode_active')){
                element.removeClass('draw_mode_active blue white-text')
            }else{
                // if(element.attr("shape_type") == "image"){
                //     $(`#new_layer_cube [shape_type]`).removeClass('draw_mode_active blue white-text')
                // }else{
                //     $(`#new_layer_cube [shape_type='image']`).removeClass('draw_mode_active blue white-text')
                // }
                element.addClass('draw_mode_active blue white-text')
            }
            let draw_mode = []
            $(`#new_layer_cube [shape_type].draw_mode_active`).each(function(k,v){
                draw_mode.push($(v).attr("shape_type"))
            })
            $(`#new_layer_cube [name='draw_mode']`).val(draw_mode.join("_"))
        }
        function load_draw_mode_layer_detail(draw_mode){
            $(`#new_layer_cube [name='draw_mode']`).val(draw_mode.join("_"))
            $.each(draw_mode,function(k,v){
                if($(`#new_layer_cube [shape_type='${v}']`).length>0){
                    $(`#new_layer_cube [shape_type='${v}']`).addClass("draw_mode_active blue white-text")
                }
            })
        }
        function launch_layer_detail(name=null,with_style=true){
            let style_html = ''
            let action_html = ''
            if(name === null){
                action_html = `<div class="btn-small but" onclick="new_layer()">
                    Add Layer
                </div>`
            }else{
                action_html = `<div class="btn-small but" onclick="update_layer_settings('${name}')">
                    Update Layer
                </div>`
            }
            if(with_style){
                style_html = `<div class="col s12 h3">
                    Style
                </div>
                <div class="col s12 row" style="gap:0">
                    ${render_style()}
                </div>`
            }
            let shape_type_html = ''
            $.each(draw_mode_button,function(k,v){
                shape_type_html += v(`set_draw_mode_layer_detail($(this));`)
            })
            let format_html = `<div id="new_layer_cube" class="row" style="padding-top:4vh;">
                <div class="col s12 h3">
                    Basic Info
                </div>
                <div class="col s12 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        Name
                    </div>
                    <div style="width:50%;">
                        <input type="text" class="browser-default" name="alias" id="flp_layer_name" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                    </div>
                </div>
                <div class="col s12 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        Description
                    </div>
                    <div style="width:50%;">
                        <textarea class="browser-default" name="description" style="width:100%;text-align:left;min-height:2rem;height:2rem;padding:0.5rem;"></textarea>
                    </div>
                </div>
                <div class="col s12 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        Type
                    </div>
                    <div style="width:50%;">
                        <input name="draw_mode" type="hidden">
                        <div style="display:flex;gap:1rem;flex-wrap:wrap;gap:0.25rem 0.5rem;padding:">
                            ${shape_type_html}
                        </div>
                    </div>
                </div>
                <div class="col s12 valign-wrapper row" style="gap:0;">
                    <div class="col s12 valign-wrapper">
                        <div class="valign-wrapper" style="flex-grow:1">
                            Available for Public
                        </div>
                        <div style="width:50%;">
                            <select class="browser-default" name="public" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                                <option value="0" selected>No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>
                    </div>
                    <div class="col s12 valign-wrapper">
                        <div class="valign-wrapper" style="flex-grow:1">
                            Influence on Price
                        </div>
                        <div style="width:50%;">
                            <select class="browser-default" name="influence_price" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                                <option value="0" selected>No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>
                    </div>
                    <div class="col s12 valign-wrapper">
                        <div class="valign-wrapper" style="flex-grow:1">
                            Affecting Booth Type Calculation
                        </div>
                        <div style="width:50%;">
                            <select class="browser-default" name="accounted_for_neighbor" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                                <option value="0" selected>No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>
                    </div>
                    <div class="col s12 valign-wrapper">
                        <div class="valign-wrapper" style="flex-grow:1">
                            Traversable
                        </div>
                        <div style="width:50%;">
                            <select class="browser-default" name="traversable" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                                <option value="0" selected>No</option>
                                <option value="1">Yes</option>
                            </select>
                        </div>
                    </div>
                </div>
                ${style_html}
                <div class="col s12">
                    ${action_html}
                </div>
            </div>`
            launch_popup_window(format_html)
            if(name){
                if(swf_map.layers[name]){
                    $.each(swf_map.layers[name].attributes.data,function(k,v){
                        if($(`#new_layer_cube [name='${k}']`).length>0){
                            $(`#new_layer_cube [name='${k}']`).val(v)
                        }
                    })
                    if(swf_map.layers[name].attributes.data.draw_mode){
                        load_draw_mode_layer_detail(swf_map.layers[name].attributes.data.draw_mode)
                    }
                    if(swf_map.layers[name].attributes.data.feature_options){
                        load_style_to_form(swf_map.layers[name].attributes.data.feature_options,$(`#new_layer_cube`))
                    }
                }
            }
        }
        function new_layer(){
            var valid                                                               =   true;
            let layer_params = prep_layer_params()
            layer_params.order = (swf_map.max_order+1000)

             if(layer_params.alias === ''){
                $('#flp_layer_name').addClass('invalid');
                var error_html                                                      =   `<div class="error_message" style="padding-left: 0;">
                                                                                            <?= t('Layer name is required') ?>
                                                                                        </div>`;

               $('#flp_layer_name').after(error_html);
                valid                                                               =   false;
            }

            if(valid) {
                server({
                action:"CREATE_FLOORPLAN_LAYER",
                name:layer_params.alias,
                settings:layer_params,
                description:layer_params.description,
                influence_price_flag:(layer_params.influence_price?1:0),
                floorplan_id:swf_map.floorplan_id,
                },function(response_object){
                    swf_map.make_layer({...layer_params,name:response_object})
                    setTimeout(function(){
                        popup_close()
                    },100)
                })
            }
        }
        function update_booth_id(id,booth_id=null){
            let data = []
            if(booth_id===null){
                let response_object = id
                try{
                    if(typeof response_object == "string"){
                        data = JSON.parse(response_object)
                    }
                    if(response_object instanceof Array){
                        data = response_object
                    }
                }catch(error){}
            }else{
                if(booth_id){
                    data = [[id,booth_id]]
                }
            }
            $.each(data,function(k,v){
                let layer = swf_map.get_feature('booth',v[0])
                if(layer){
                    layer.layer.attributes.data.booth_id = v[1]
                }
            })
        }
        function update_layer_settings(name){
            let layer_params = prep_layer_params(name)
            if(layer_params.alias){
                server({
                    action:"UPDATE_FLOORPLAN_LAYER",
                    name:layer_params.alias,
                    description:layer_params.description,
                    settings:layer_params,
                    order:layer_params.order,
                    influence_price_flag:(layer_params.influence_price?1:0),
                    floorplan_id:swf_map.floorplan_id,
                    floorplan_layer_id:name,
                },function(response_object){
                    $(`[layer='${name}'] .layer_name`).html(layer_params.alias)
                    $.each(layer_params,function(k,v){
                        if(swf_map.layers[name].hasOwnProperty(k)){
                            swf_map.layers[name][k] = v
                        }
                        if(swf_map.layers[name].attributes.data.hasOwnProperty(k)){
                            swf_map.layers[name].attributes.data[k] = v
                        }
                    })
                    let add_feature_html = evaluate_draw_mode(name,layer_params.draw_mode)
                    $(`[layer='${name}'] .layer_draw`).replaceWith($(add_feature_html))
                    setTimeout(function(){
                        popup_close()
                    },100)
                })
            }
        }
        function prep_layer_params(name=null){
            let original_params = {}
            if(name!=null){
                if(swf_map.layers[name]){
                    $.each(["alias","draw_mode","feature_options","accounted_for_neighbor","public","traversable","influence_price","description","order"],function(k,v){
                        if(swf_map.layers[name].attributes.data.hasOwnProperty(v)){
                            original_params[v] = swf_map.layers[name].attributes.data[v]
                        }
                    })
                }
            }
            let layer_params = {}
            if($("#new_layer_cube:visible").length>0){
                layer_params = {
                    alias:$("#new_layer_cube [name='alias']").val(),
                    draw_mode:$("#new_layer_cube [name='draw_mode']").val().split("_"),
                    accounted_for_neighbor:$("#new_layer_cube [name='accounted_for_neighbor']").val()*1,
                    public:$("#new_layer_cube [name='public']").val()*1,
                    traversable:$("#new_layer_cube [name='traversable']").val()*1,
                    influence_price:$("#new_layer_cube [name='influence_price']").val()*1,
                    description:$("#new_layer_cube [name='description']").val(),
                }
            }
            layer_params = {...original_params,...layer_params}
            if($("#new_layer_cube:visible").length>0){
                $.each(["label_color","label_position","label_rotation","opacity","fillOpacity","fillColor","color","weight"],function(k,v){
                    if(!(layer_params.hasOwnProperty("feature_options"))){
                        layer_params.feature_options = {}
                    }
                    if($(`#new_layer_cube [name='${v}']`).length>0){
                        let valx = $(`#new_layer_cube [name='${v}']`).val()
                        if(valx){
                            layer_params.feature_options[v] = valx
                        }
                        if(["rotation","weight"].includes(v)){
                            if(!(valx)){
                                layer_params.feature_options[v] = 0
                            }
                        }
                    }
                })
            }
            return layer_params
        }
        function toggle_style_item(){
            if($("#style_layer_item_panel_flag").hasClass('mode_active')){
                swf_map.remove_panel('style_feature_panel')
                $("#style_layer_item_panel_flag").removeClass("mode_active blue white-text")
            }else{
                if(swf_map.active_target){
                    launch_style_layer_item(swf_map.active_target.attributes.data.layer,swf_map.active_target.attributes.data.id,1)
                }
                $("#style_layer_item_panel_flag").addClass("mode_active blue white-text")
            }
        }
        function toggle_detail_item(){
            if($("#detail_layer_item_panel_flag").hasClass('mode_active')){
                swf_map.remove_panel('detail_feature_panel')
                $("#detail_layer_item_panel_flag").removeClass("mode_active blue white-text")
            }else{
                if(swf_map.active_target){
                    launch_detail_layer_item(swf_map.active_target.attributes.data.layer,swf_map.active_target.attributes.data.id,1)
                }
                $("#detail_layer_item_panel_flag").addClass("mode_active blue white-text")
            }
        }
        function toggle_sales_booth(){
            // alert('clicked');
            if($("#sales_booth_panel_flag").hasClass('mode_active')){
                swf_map.remove_panel('booth_sales_panel')
                $("#sales_booth_panel_flag").removeClass("mode_active blue white-text")
            }else{
                $("#sales_booth_panel_flag").addClass("mode_active blue white-text")
                if(swf_map.active_target){
                    launch_booth_sales(swf_map.active_target.attributes.data.id,1)
                }
            }
        }
        function launch_booth_details(booth){
            if(booth.hasOwnProperty('target')){
                booth = booth.target
            }
            if(booth.hasOwnProperty("attributes")){
                let data = booth.attributes.data
                let format_html = ""
                if(data.booth_id){
                    server({
                        action:"GET_BOOTH_DETAILS",
                        booth_id:data.booth_id,
                    },function(booth){
                        let remove_element = ""
                        if([0,"0","available"].includes(data.status) || !(data.status)){
                            remove_element = `<div class="but" style="background-color:var(--color_alert);color:var(--color_text_light);" onclick="delete_booth($('#booth_details_to_data').prop('checked'))"><?= t('Delete Booth') ?></div>
                            <div>
                                <p style="margin:unset!important;">
                                    <label>
                                        <input type="checkbox" id="booth_details_to_data" class="filled-in" />
                                        <span><i class="h6" style="line-height:24px;"><?= t("Remove from booth list") ?></i></span>
                                    </label>
                                </p>
                            </div>`
                        }
                        let space_only_enabled = false
                        if(booth.packages && booth.packages.length>0){
                            let found = false
                            $.each(booth.packages,function(k,v){
                                if(v.package_type == "space_only"){
                                    found = true
                                }
                            })
                            if(found){
                                space_only_enabled = true
                            }
                        }
                        if(!(space_only_enabled) && booth.space_only_flag==1){
                            space_only_enabled = true
                        }
                        format_html = `<div class="row" style="padding-top:4vh;gap:1rem 0;">
                            <div class="col s12 h1" style="text-align:center;">
                                Booth Details
                            </div>
                            <input type="hidden" id="booth_details_feature_id" value="${data.id}">
                            <input type="hidden" id="booth_details_booth_id" value="${data.booth_id}">
                            <div class="col s12">
                                <div class="row" style="gap:1rem 0;max-height:75vh;overflow:auto;padding-right:1rem;">
                                    <div class="col s6 valign-wrapper">
                                        <?= t('Name') ?>
                                    </div>
                                    <div class="col s6 valign-wrapper">
                                        <input type="text" id="booth_details_name" class="browser-default" style="width:100%" value="${data.name}">
                                    </div>
                                    <div class="col s6 valign-wrapper">
                                        <?= t('Available Package') ?>
                                    </div>
                                    <div class="col s6 valign-wrapper">
                                        <div id="booth_packages_selector" style="width:100%;">
                                        </div>
                                    </div>
                                    <div class="col s6 valign-wrapper">
                                        <?= t('Available on Space Only') ?>
                                    </div>
                                    <div class="col s6 valign-wrapper">
                                        <p style="margin:unset!important;">
                                            <label>
                                                <input type="checkbox" id="booth_details_space_only_flag" class="filled-in" ${space_only_enabled?"checked":""} />
                                                <span></span>
                                            </label>
                                        </p>
                                    </div>
                                    <div class="col s12 valign-wrapper">
                                        <?= t('Description') ?>
                                    </div>
                                    <div class="col s12 valign-wrapper">
                                        <textarea id="booth_details_description" data-value="${booth.description??""}"></textarea>
                                    </div>
                                    <div class="col s6 valign-wrapper">
                                        <?= t('Fascia') ?>
                                    </div>
                                    <div class="col s6 valign-wrapper">
                                        <input type="text" id="booth_details_fascia" class="browser-default" style="width:100%;" value="${booth.fascia??""}">
                                    </div>
                                    <div class="col s12 valign-wrapper" data-value="${booth.note??""}">
                                        <?= t('Note') ?>&nbsp;<i>(<?= t('only visible for organiser') ?>)</i>
                                    </div>
                                    <div class="col s12 valign-wrapper">
                                        <textarea id="booth_details_note" data-value="${booth.note??""}"></textarea>
                                    </div>
                                </div>
                                <div class="row" style="gap:1rem 0;margin-top:1rem;">
                                    <div class="col s6 valign-wrapper" style="gap:1rem;">
                                        ${remove_element}
                                    </div>
                                    <div class="col s6 valign-wrapper" style="justify-content:end;gap:1rem;">
                                        <div class="but" style="background-color:var(--color_alert);color:var(--color_text_light);" onclick="popup_close()"><?= t('Cancel') ?></div>
                                        <div class="but" style="background-color:var(--color_flow);color:var(--color_text_light);" onclick="save_booth_details()"><?= t('Save') ?></div>
                                    </div>
                                <//div>
                            </div>
                        </div>`
                        launch_popup_window(format_html)
                        setTimeout(function(){
                            if($("#booth_details_description").length>0){
                                component_editor('booth_details_description')
                            }
                            if($("#booth_details_note").length>0){
                                component_editor('booth_details_note')
                            }
                            if($("#booth_packages_selector").length>0){
                                component_selector({
                                    type:"multiple",
                                    element_id:"booth_packages_selector",
                                    action:"GET_PACKAGES",
                                    booth_id:data.booth_id,
                                    package_type:'booth',
                                    event_id:swf_map.event_id,
                                    values:booth.packages,
                                })
                            }
                        },100)
                    })
                }else{
                    format_html = `<div class="row" style="padding-top:4vh;gap:1rem 0;">
                        <div class="col s12 h5" style="text-align:center;"><?= t('Floorplan has not been saved') ?></div>
                        <div class="col s12 h5" style="text-align:center;"><?= t('OR') ?></div>
                        <div class="col s12 h5" style="text-align:center;"><?= t('Select pre-existing booth that is not yet in the floorplan') ?></div>
                        <div class="col s12 h5" style="text-align:center;">
                            <div id="existing_booth_selector"></div>
                        </div>
                        <div class="col s12 h5" style="text-align:center;">
                            <div id="existing_booth_selector"></div>
                        </div>
                        <div class="col s12 h5 valign-wrapper" style="text-align:center;gap:0 1rem;">
                            <div class="but" style="background-color:var(--color_alert);color:var(--color_text_light)" onclick="popup_close()">Cancel</div>
                            <div class="but" style="background-color:var(--color_flow);color:var(--color_text_light)" onclick="assign_missing_booth_id('${data.id}')">Proceed</div>
                        </div>
                    </div>`
                    launch_popup_window(format_html)
                    component_selector({
                        action:"GET_BOOTH_LIST",
                        not_on_floorplan:1,
                        floorplan_id:swf_map.floorplan_id,
                        element_id:'existing_booth_selector',
                        entity:'existing_booth',
                    })
                }
            }
        }
        function assign_missing_booth_id(id){
            let booth = swf_map.get_feature('booth',id)
            if(booth && ($('#existing_booth_id').val())){
                booth = booth.layer
                update_booth_id(id,$('#existing_booth_id').val())
                popup_close()
                launch_booth_details(booth)
            }
        }
        function delete_booth(to_data=false){
            if($("#booth_details_booth_id").length>0){
                let booth_feature = swf_map.get_feature("booth",$("#booth_details_feature_id").val())
                if(booth_feature){
                    if([0,"0","available"].includes(booth_feature.layer.attributes.data.status) || !(booth_feature.layer.attributes.data.status)){
                        $(".spining_loader").show()
                        swf_map.remove_feature(booth_feature.layer)
                        server_save_all(function(){
                            if(to_data){
                                let api_params = {
                                    action:"DELETE_BOOTH",
                                    booth_id:$("#booth_details_booth_id").val(),
                                }
                                server(api_params,function(){
                                    $(".spining_loader").hide()
                                    popup_close()
                                })
                            }else{
                                $(".spining_loader").hide()
                                popup_close()
                            }
                        })
                    }
                }
            }
        }
        function save_booth_details(){
            if($("#booth_details_booth_id").length>0){
                let api_params = {
                    action:"UPDATE_BOOTH",
                    booth_id:$("#booth_details_booth_id").val(),
                    fascia:$("#booth_details_fascia").val(),
                    note:$("#booth_details_note").editor_val(),
                    description:$("#booth_details_description").editor_val(),
                    name:$("#booth_details_name").val(),
                    // packages:[],
                }
                let packages = []
                if($('#booth_details_space_only_flag').prop('checked')){
                    api_params.space_only_flag = 1
                    packages.push({id:'space_only',name:"Space Only"})
                }else{
                    api_params.space_only_flag = 0
                }
                if($("#booth_packages_selector_multiple_data").data('data')){
                    $.each($("#booth_packages_selector_multiple_data").data('data'),function(index,package){
                        packages.push({id:package.id,name:package.name})
                    })
                }
                api_params.packages = packages
                if(api_params.booth_id){
                    let booth_feature = swf_map.get_feature("booth",$("#booth_details_feature_id").val())
                    if(booth_feature){
                        booth_feature.layer.attributes.data.name = api_params.name
                        $(".spining_loader").show()
                        server(api_params,function(response_object){
                            server_save_floorplan_layers(function(a){
                                rename_item('booth',$('#booth_details_feature_id').val(),api_params.name)
                                $(".spining_loader").hide()
                                popup_close()
                            })
                        })
                    }
                }
            }
        }
        function launch_booth_sales(id,override=0){
            let data = swf_map.get_feature("booth",id).layer.attributes.data
            let format_html = `<div class="row" style="padding-top:4vh;">
                <div class="col s12" id="booth_sales_cube">

                </div>
            </div>`
            if($("#sales_booth_panel_flag").hasClass("mode_active") || override){
                launch_popup_window(format_html)
                if(data.booth_id){
                    swappy({widget:"popup_booth_sale",cube:"booth_sales_cube",booth_id:data.booth_id})
                }
            }
        }
        function launch_style_layer_item(layer_name,id,override=0){
            let data = swf_map.get_feature(layer_name,id).layer.attributes.data
            let layer_alias = swf_map.layers[layer_name].alias
            let format_html = `<div>
                <div class="row z-depth-1" layer="${data.layer}" item="${data.id}" style="gap:0;width:300px;z-index:100002;border-radius:2vmin;padding:1vmin;background-color:white;">
                    <div class="col s12 h3" style="display:flex;gap:1rem;">
                        <div class="valign-wrapper">
                            <span class="material-symbols-outlined">palette</span>
                        </div>
                        <div class="valign-wrapper" style="flex-grow:1;">
                            ${data.name}
                        </div>
                        <div class="valign-wrapper" onclick="swf_map.remove_panel('style_feature_panel')">
                            <span class="material-symbols-outlined">close</span>
                        </div>
                    </div>
                    <div class="col s12" style="padding-bottom:0.5rem;margin-bottom:0.5rem;border-bottom:1px solid black;">
                    </div>
                    <div class="col s12">
                        <div class="row" style="gap:0;">
                            <div class="col s12 valign-wrapper">
                                <div class="valign-wrapper" style="flex-grow:1">
                                    Layer
                                </div>
                                <div style="width:50%;">
                                    <input type="text" readonly value="${layer_alias}" class="browser-default" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                                </div>
                            </div>
                            ${render_style()}
                            <div class="col s12 valign-wrapper style_panel_image_container">
                            </div>
                            <div class="col s12 valign-wrapper" style="justify-content:end;margin:1rem 0;">
                                <div class="but btn-small apply_feature_style" onclick="load_item_style_from_form('${data.layer}','${data.id}')">Apply Style On Item</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>`
            format_html = $(format_html)
            if($("#style_layer_item_panel_flag").hasClass("mode_active") || override){
                swf_map.add_panel({
                    text:format_html,
                    position:"bottom left",
                    id:"style_feature_panel",
                    duration:0,
                })
                setTimeout(function(){
                    load_style_to_form(data.feature_options,$(`#style_feature_panel [layer='${data.layer}'][item='${data.id}']`))
                    if(data.image){
                        $('.style_panel_image_container').html(`
                            <div class="row" style="width:100%;">
                                <div class="col s12 valign-wrapper" style="margin:1vh 0;">
                                    <div class="draw_image" style="height:20vh;width:100%;background-image:url('${data.image.image}');background-size:contain;background-position:center;background-repeat:no-repeat;"></div>
                                </div>
                                <div class="col s12 valign-wrapper" style="flex-wrap:wrap;gap:0.25rem;">
                                    <div class="but" style="width:100%;flex-grow:1;flex-shrink:0;" onclick="upload_base_image($(this))">Upload New Image</div>
                                </div>
                            </div>
                        `)
                    }
                },100)
            }
        }
        function rename_item(layer_name,id,name){
            if(name){
                let layer = swf_map.get_feature(layer_name,id)
                layer.layer.attributes.data.name=name;
                layer.label.removeFrom(swf_map.map);
                layer.label.removeFrom(layer.parent_layer);
                layer.parent_layer.addLayer(swf_map.add_label(layer.layer));
                swf_map.set_font_size_layer(layer.layer);
                if(layer.layer.attributes.data.layer == "booth"){
                    if(layer.layer.attributes.data.booth_id){
                        server({
                            action:"UPDATE_BOOTH",
                            booth_id:layer.layer.attributes.data.booth_id,
                            name:name,
                        },function(response_object){
                        })
                    }
                }
            }
        }
        function launch_detail_layer_item(layer_name,id,override=0){
            let layer = swf_map.get_feature(layer_name,id)
            swf_map.calc_overlaps(layer.layer,false)
            let data = layer.layer.attributes.data
            let layer_alias = swf_map.layers[layer_name].alias
            let attributes_html_booth = ''
            if(data.layer == "booth"){
                attributes_html_booth = `<div class="col s12 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        <u>Type</u>
                    </div>
                    <div style="width:50%;">
                        <select class="browser-default" name="neighbor_type" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                            <option value="" selected disabled>None</option>
                            <option value="island">Island</option>
                            <option value="peninsula">Peninsula</option>
                            <option value="row">Row</option>
                            <option value="corner">Corner</option>
                        </select>
                    </div>
                </div>
                <div class="col s12 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        <u>Lock Type</u>
                    </div>
                    <div style="width:50%;">
                        <select class="browser-default" name="lock_neighbor_type" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                            <option value="0" selected>Auto Calculation</option>
                            <option value="1">Locked</option>
                        </select>
                    </div>
                </div>`
            }
            let dimension_html = `<div class="col s6 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        X
                    </div>
                    <div style="width:60px;">
                        <input type="number" class="browser-default" name="x" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;" disabled>
                    </div>
                </div>
                <div class="col s6 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        Y
                    </div>
                    <div style="width:60px;">
                        <input type="number" class="browser-default" name="y" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;" disabled>
                    </div>
                </div>`
            if(["line"].includes(data.shape_type)){
                dimension_html += `<div class="col s6 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        Length
                    </div>
                    <div style="width:60px;">
                        <input type="number" class="browser-default" name="length" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;" disabled>
                    </div>
                </div>`
            }
            if(["rectangle","polygon","evenpolygon","circle","polycircle","clipcircle"].includes(data.shape_type)){
                dimension_html += `<div class="col s6 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        Perimeter
                    </div>
                    <div style="width:60px;">
                        <input type="number" class="browser-default" name="length" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;" disabled>
                    </div>
                </div>
                <div class="col s6 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        Area
                    </div>
                    <div style="width:60px;">
                        <input type="number" class="browser-default" name="area" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;" disabled>
                    </div>
                </div>
                <div class="col s6 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        Width
                    </div>
                    <div style="width:60px;">
                        <input type="number" class="browser-default" name="width" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                    </div>
                </div>
                <div class="col s6 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        Depth
                    </div>
                    <div style="width:60px;">
                        <input type="number" class="browser-default" name="height" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                    </div>
                </div>
                <div class="col s6 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        <u>Rotation</u>
                    </div>
                    <div style="width:60px;">
                        <input type="number" class="browser-default" name="rotation" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                    </div>
                </div>
                <div class="col s6 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        <u>Reduction</u>
                    </div>
                    <div style="width:60px;">
                        <input type="number" class="browser-default" name="reduction" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                    </div>
                </div>
                <div class="col s6 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        Surface
                    </div>
                    <div style="width:60px;">
                        <input type="number" class="browser-default" name="surface" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;" readonly>
                    </div>
                </div>`
            }
            if(["point","line","rectangle","polygon","evenpolygon","circle","polycircle","clipcircle"].includes(data.shape_type)){
                dimension_html += `<div class="col s6 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        <u>Height</u>
                    </div>
                    <div style="width:60px;">
                        <input type="number" class="browser-default" name="elevation" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                    </div>
                </div>`
            }
            if(["rectangle","polygon","evenpolygon","circle","polycircle","clipcircle"].includes(data.shape_type)){
                dimension_html += `<div class="col s6 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        <u>Floor</u>
                    </div>
                    <div style="width:60px;">
                        <input type="number" class="browser-default" name="floor" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                    </div>
                </div>
                <div class="col s6 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        <u>Ceil</u>
                    </div>
                    <div style="width:60px;">
                        <input type="number" class="browser-default" name="ceil" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                    </div>
                </div>`
            }
            if(["evenpolygon"].includes(data.shape_type)){
                dimension_html += `<div class="col s6 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        Sides
                    </div>
                    <div style="width:60px;">
                        <input type="number" class="browser-default" name="sides" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;" disabled>
                    </div>
                </div>`
            }
            if(["evenpolygon","circle","polycircle"].includes(data.shape_type)){
                dimension_html += `<div class="col s6 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        Radius
                    </div>
                    <div style="width:60px;">
                        <input type="number" class="browser-default" name="radius" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;" disabled>
                    </div>
                </div>`
            }
            if(["clipcircle"].includes(data.shape_type)){
                dimension_html += `<div class="col s6 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        Start Angle
                    </div>
                    <div style="width:60px;">
                        <input type="number" class="browser-default" name="start_angle" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;" readonly>
                    </div>
                </div>
                <div class="col s6 valign-wrapper">
                    <div class="valign-wrapper" style="flex-grow:1">
                        End Angle
                    </div>
                    <div style="width:60px;">
                        <input type="number" class="browser-default" name="end_angle" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;" readonly>
                    </div>
                </div>`
            }
            let overlaps_html = "";
            let overlaps_area = 0
            let remaining_area = data.area
            if(data.overlaps){
                $.each(data.overlaps,function(overlaps_layer_name,overlaps_item){
                    if(swf_map.layers[overlaps_layer_name]){
                        $.each(overlaps_item,function(index,overlaps_item_id){
                            let l = swf_map.get_feature(overlaps_layer_name,overlaps_item_id)
                            if(l){
                                overlaps_area += l.layer.attributes.data.area
                                remaining_area -= l.layer.attributes.data.area
                                overlaps_html += `
                                <div class="col s4" style="font-weight:700;">${swf_map.layers[overlaps_layer_name].attributes.data.alias}</div>
                                <div class="col s4">${l.layer.attributes.data.name}</div>
                                <div class="col s4">${l.layer.attributes.data.area.toFixed(2)}</div>
                                `
                            }
                        })
                    }
                })
                if(remaining_area<0){
                    remaining_area = 0;
                }
                if(overlaps_area){
                    overlaps_html += `
                    <div class="col s8" style="font-weight:700;">Total Overlapped Area</div>
                    <div class="col s4">${overlaps_area.toFixed(2)}</div>
                    <div class="col s8" style="font-weight:700;">Remaining Area</div>
                    <div class="col s4">${remaining_area.toFixed(2)}</div>
                    `
                }
            }
            let dimension_hidden = (get_short_memory('dimension_hidden')==1?1:0)
            let overlap_hidden = (get_short_memory('overlap_hidden')==1?1:0)
            set_short_memory('dimension_hidden',dimension_hidden)
            set_short_memory('overlap_hidden',overlap_hidden)
            let format_html = `<div>
                <div class="row z-depth-1" layer="${data.layer}" item="${data.id}" style="gap:0;width:300px;z-index:100002;border-radius:2vmin;padding:1vmin;background-color:white;">
                    <div class="col s12 h3" style="display:flex;gap:1rem;">
                        <div class="valign-wrapper">
                            <span class="material-symbols-outlined">library_books</span>
                        </div>
                        <div class="valign-wrapper" style="flex-grow:1;">
                            ${data.name}
                        </div>
                        <div class="valign-wrapper" onclick="swf_map.remove_panel('detail_feature_panel')">
                            <span class="material-symbols-outlined">close</span>
                        </div>
                    </div>
                    <div class="col s12" style="padding-bottom:0.5rem;margin-bottom:0.5rem;border-bottom:1px solid black;">
                    </div>
                    <div class="col s12">
                        <div class="row" style="gap:0;margin-bottom:1rem;">
                            <div class="col s12 valign-wrapper">
                                <div class="valign-wrapper" style="flex-grow:1">
                                    Layer
                                </div>
                                <div style="width:50%;">
                                    <input type="text" readonly value="${layer_alias}" class="browser-default" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;">
                                </div>
                            </div>
                            <div class="col s12 valign-wrapper">
                                <div class="valign-wrapper" style="flex-grow:1">
                                    Name
                                </div>
                                <div style="width:50%;">
                                    <input type="text" value="${data.name}" class="browser-default" style="width:100%;text-align:right;height:2rem;padding:0 0.5rem;" onchange="rename_item('${data.layer}','${data.id}',$(this).val())">
                                </div>
                            </div>
                        </div>
                        <div class="row" style="gap:1rem 0;">
                            <div class="col s12 valign-wrapper" style="font-weight:900;" onclick="$(this).siblings().toggle();set_short_memory('dimension_hidden',$(this).siblings().is(':visible')?0:1);">
                                <span class="material-symbols-outlined">straighten</span>&nbsp;Dimension
                            </div>
                            <div class="col s12 row dimension" style="gap:0 1rem;margin-bottom:1rem;${dimension_hidden?"display:none;":""}">
                                ${dimension_html}
                                ${attributes_html_booth}
                            </div>
                        </div>
                        <div class="row" style="gap:1rem 0;">
                            <div class="col s12 valign-wrapper" style="font-weight:900;" onclick="$(this).siblings().toggle();set_short_memory('overlap_hidden',$(this).siblings().is(':visible')?0:1);">
                                <div>
                                    <span class="material-symbols-outlined">straighten</span>&nbsp;Overlapping Area
                                </div>
                                <div>
                                    ${overlaps_area.toFixed(2)}
                                </div>
                            </div>
                            <div class="col s12 row overlap" style="gap:0 1rem;margin-bottom:1rem;max-height:20vh;overflow:auto;${overlap_hidden?"display:none;":""}">
                                ${overlaps_html}
                            </div>
                        </div>
                    </div>
                </div>
            </div>`
            format_html = $(format_html)
            if($("#detail_layer_item_panel_flag").hasClass("mode_active") || override){
                swf_map.add_panel({
                    text:format_html,
                    position:"bottom left",
                    id:"detail_feature_panel",
                    duration:0,
                })
                setTimeout(function(){
                    load_dimension_to_form(data,$(`#detail_feature_panel [layer='${data.layer}'][item='${data.id}']`))
                    $(`#detail_feature_panel [layer='${data.layer}'][item='${data.id}'] .dimension [name]:not([readonly]):not([disabled])`).on("change",function(){
                        let tho = $(this)
                        if(data.layer == "booth"){
                            switch(tho.attr('name')){
                                case "neighbor_type":
                                    $(`#detail_feature_panel [layer='${data.layer}'][item='${data.id}'] .dimension [name='lock_neighbor_type']`).val(1)
                                break;
                                case "lock_neighbor_type":
                                    if(tho.val()==0 || tho.val()=="0"){
                                        $(`#detail_feature_panel [layer='${data.layer}'][item='${data.id}'] .dimension [name='neighbor_type']`).val(get_booth_type(swf_map.get_feature(data.layer,data.id).layer))
                                    }
                                break;
                            }
                        }
                        if(tho.val() || tho.val()=="0"){
                            load_item_dimension_from_form(data.layer,data.id)
                        }
                    })
                },100)
            }
        }
        function save_floorplan(){
            server_save_floorplan({
                name:$("#floorplan_name").val(),
                width:swf_map.warp_util.width,
                height:swf_map.warp_util.height,
                id:swf_map.floorplan_id,
            })
        }
        function server_save_floorplan(params,callback=null){
            let default_params = {
                event_id:'<?= $event_id ?>',
            }
            params = {
                ...default_params,
                ...params,
                action:"SAVE_FLOORPLAN",
            }
            server(params,function(response_object){
                if(typeof callback == "function"){
                    callback(response_object)
                }
            })
        }
        function server_save_floorplan_layers(callback=null){
            let json = swf_map.export_layer()
            if(json){
                $.each(json.features,function(k,v){
                    if(v.properties.layer=="booth"){
                        if(!(v.properties.status)){
                            json.features[k].properties.status = "available"
                        }
                    }
                })
                let server_object = {
                    action:"SET_FLOORPLAN",
                    json:JSON.stringify(json),
                    floorplan_id:swf_map.floorplan_id
                }
                server(server_object,function(response_object){
                    update_booth_id(response_object)
                    if(typeof callback == "function"){
                        callback(response_object)
                    }
                })
            }else{
                if(typeof callback == "function"){
                    callback(null)
                }
            }
        }
        function server_save_floorplan_settings(callback=null){
            let layers = []
            $('#floorplan_layers_cube>[layer]').each(function(k,v){
                let layer_name = $(v).attr('layer')
                if(swf_map.layers.hasOwnProperty(layer_name)){
                    if(swf_map.layers[layer_name].attributes.data.public){
                        layers.push(layer_name)
                    }
                }
            })
            let ok_go = true
            let settings = {
                available_packages:[],
            }
            if(swf_map.hasOwnProperty('floorplan_settings')){
                if(swf_map.floorplan_settings){
                    if(swf_map.floorplan_settings.hasOwnProperty('available_packages')){
                        if(swf_map.floorplan_settings.available_packages){
                            settings.available_packages = swf_map.floorplan_settings.available_packages
                        }
                    }
                }
            }
            if(swf_map.layers.booth.attributes.data.style_category){
                settings.booth_style_category = {...swf_map.layers.booth.attributes.data.style_category}
            }
            if(Object.keys(swf_map.grids).length>0){
                settings = {
                    ...settings,
                    grid_x:swf_map.grids[Object.keys(swf_map.grids)[0]].tl[0],
                    grid_y:swf_map.grids[Object.keys(swf_map.grids)[0]].br[1],
                }
            }
            let server_object = {
                action:"UPDATE_FLOORPLAN",
                floorplan_id:swf_map.floorplan_id,
            }
            if($("[name='base_image_width']").length>0){
                if($("[name='base_image_width']").val()){
                    server_object.width = $("[name='base_image_width']").val()
                }
            }
            if($("[name='base_image_height']").length>0){
                if($("[name='base_image_height']").val()){
                    server_object.height = $("[name='base_image_height']").val()
                }
            }
            if(swf_map.base_image.hasOwnProperty('base')){
                if(swf_map.base_image.base._url){
                    ok_go = false
                    swf_map.export_image({
                        layers:layers,
                        callback:function(thumbnail){
                            settings = {
                                ...settings,
                                base_image:swf_map.base_image.base.attributes.data,
                                thumbnail:thumbnail
                            }
                            server_object.settings = settings
                            server(server_object,function(response_object){
                                if(typeof callback == "function"){
                                    callback(response_object)
                                }
                            })
                        }
                    })
                }
            }else{
                server_object.settings = settings
                server(server_object,function(response_object){
                    if(typeof callback == "function"){
                        callback(response_object)
                    }
                })
            }
            if(ok_go){
                if(typeof callback == "function"){
                    callback(null)
                }
            }
        }
        function server_update_layer_json(name,callback=null){
            if(swf_map.layers.hasOwnProperty(name)){
                let layer_geojson = swf_map.export_layer({layer:name,ignorePublic:true})
                if(!layer_geojson){
                    layer_geojson = {
                        "type": "FeatureCollection",
                        "features": []
                    }
                }
                let layer_params = prep_layer_params(name)
                if(layer_params.alias){
                    server({
                        action:"UPDATE_FLOORPLAN_LAYER",
                        settings:layer_params,
                        order:layer_params.order,
                        json:layer_geojson,
                        floorplan_id:swf_map.floorplan_id,
                        floorplan_layer_id:name,
                    },function(response_object){
                        if(typeof callback == "function"){
                            callback(response_object)
                        }
                    })
                }
            }
        }
        function import_booths_from_v8(floorplan_id){
            server({
                action:"GET_FLOORPLAN",
                floorplan_id:floorplan_id,
            },function(floorplan_response_object){
                if(floorplan_response_object.json){
                    if(floorplan_response_object.json.hasOwnProperty("features")){
                        trigger_ready = false
                        let sorted_json = JSON.parse(JSON.stringify(floorplan_response_object.json))
                        sorted_json.features = []
                        $.each(floorplan_response_object.json.features,function(k,v){
                            if(v.properties.layer=='booth'){
                                v.properties.id = "booth_"+swf_floorplan.generate_uuid("xyx7yxy")
                                v.properties.overlaps={}
                                v.properties.status="available"
                                v.properties.booth_id=null
                                if(!v.properties.hasOwnProperty('booth_id')){
                                    v.properties.booth_id = null
                                }
                                if(!v.properties.hasOwnProperty('status')){
                                    v.properties.status = "available"
                                }else{
                                    if(!(v.properties.status)){
                                        v.properties.status = "available"
                                    }
                                }
                                sorted_json.features.push(v)
                            }
                        })
                        swf_map.import_layer(sorted_json)
                    }
                }
            })
        }
        function add_items_v7(response_object){
            let data = JSON.parse(JSON.stringify(response_object))
            let source_plane = [
                [0,0],
                [data.floorplan_width*1,0],
                [data.floorplan_width*1,data.floorplan_height*1],
                [0,data.floorplan_height*1],
            ]
            let target_plane = [
                [0,data.floorplan_height*1],
                [data.floorplan_width*1,data.floorplan_height*1],
                [data.floorplan_width*1,0],
                [0,0],
            ]
            let booths = data.booths
            let floorplan_items = data.floorplan_items
            let factor = data.cube_width/data.floorplan_width
            let result = {
                booths:[],
                items:[],
                warp_util:new swf_geom({source:source_plane,target:target_plane})
            }
            $.each(booths,function(index,value){
                value["factor"] = factor
                value.feature_options = {}
                value.reduction = 0
                value.surface = 0
                let x = parseFloat(value.x)
                let y = parseFloat(value.y)
                let w = parseFloat(value.width)/parseFloat(value.factor)
                let d = parseFloat(value.depth)/parseFloat(value.factor)
                if(value.definition instanceof Object){
                    if(value.definition.hasOwnProperty('label_position')){
                        if(value.definition.label_position){
                            value.feature_options.label_position = "top left"
                        }
                    }
                }
                value.events = {
                    dblclick:function(){
                        console.log("DoubleClick On Item")
                    }
                }
                value.layer = "booth"
                value.legacy = true
                let geometry = [
                    [x,y],
                    [x+w,y],
                    [x+w,(y+d)],
                    [x,(y+d)],
                ]
                geometry = result.warp_util.transform_shape({shape:geometry})
                value.xg = geometry
                value.geometry = btoa(JSON.stringify(geometry))
                value.id = "booth_"+value.id
                result.booths.push(value)
                if(w>0 && d>0){
                    swf_map.add_feature(value)
                }
            })
            $.each(floorplan_items,function(index,value){
                value["factor"] = factor
                value['background_color'] = value.color
                if(value.definition){
                    if(value.definition instanceof Object){
                        if(value.definition.hasOwnProperty('fill_color')){
                            value['background_color'] = value.definition.fill_color
                        }
                        if(value.definition.hasOwnProperty('stroke_color')){
                            value['stroke_color'] = value.definition.stroke_color
                        }
                    }
                }
                value.layer = value.fli_layer_id
                value.legacy = true
            })
            return result
        }
        function server_save_all(callback=null){
            if(!($(".save_all_button").hasClass("disabled"))){
                let flags = {
                    floorplan_layers:false,
                    floorplan_settings:false,
                }
                $(".save_all_button").addClass("disabled")
                server_save_floorplan_layers(function(a){
                    flags.floorplan_layers = true
                    server_save_floorplan_settings(function(b){
                        flags.floorplan_settings = true
                        $('#floorplan_layers_cube>[layer]').each(function(k,v){
                            let layer_name = $(v).attr('layer')
                            if(!(["booth","hall"].includes(layer_name))){
                                if(swf_map.layers.hasOwnProperty(layer_name)){
                                    flags[layer_name] = false
                                    server_update_layer_json(layer_name,function(c){
                                        flags[layer_name] = true
                                        $(".save_all_button").removeClass("disabled")
                                    })
                                }
                            }
                        })
                    })
                })
                let c = 0
                function iterate_save_all(c,callback){
                    if(c<100){
                        if(Object.keys(flags).length==2){
                            c++
                        }
                        let ok_go = null
                        $.each(flags,function(k,v){
                            if(ok_go === null){
                                ok_go = true
                            }
                            ok_go = ok_go && v
                        })
                        if(ok_go){
                            setTimeout(function(){
                                if(typeof callback == "function"){
                                    callback()
                                }
                                $(".save_all_button").removeClass("disabled")
                            },1000)
                        }else{
                            setTimeout(function(){
                                iterate_save_all(c,callback)
                            },100)
                        }
                    }else{
                        $(".save_all_button").removeClass("disabled")
                    }
                }
                iterate_save_all(c,callback)
            }
        }

        /* =====================================================================
           Floorplan Export (DXF + PDF) — standalone
           - No Tampermonkey / GM_* APIs
           - No external CDN dependencies
           - Exposes:
               window.ToddooFloorplanExporter
               window.toddoo_floorplan_export_all()
           ===================================================================== */
        (function () {
            'use strict';

            if (window.ToddooFloorplanExporter && window.toddoo_floorplan_export_all) return;

            var DEFAULTS = {
                recenter: 'none',          // 'none' | 'min'
                labelPadMM: 200,           // padding inside booth for labels (mm in geometry space)
                tolMM: 1.0,                // open-edge suppression tolerance (mm)
                marginMm: 10,              // page margin (mm)
                pdfDpi: 240,               // raster resolution used for PDF (DPI)
                jpegQuality: 0.92,         // 0..1
                includeBackground: true,   // include base image when available
                includeEmptyLayers: false, // include layers with 0 features in merged.json
                ignorePublic: true,        // export_layer ignorePublic flag (captures non-public too)
                pdfEngine: 'vector',      // 'vector' | 'raster' | 'auto' (auto => vector when jsPDF is available)
                bgMaxPx: 9000,            // background max side in pixels (vector mode)
                bgForceReencode: false,   // force re-encode background to JPEG (vector mode)
                jspdfUrl: 'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js'
            };

            function _toast(msg, cls) {
                try {
                    if (window.M && typeof window.M.toast === 'function') {
                        window.M.toast({ text: String(msg || ''), classes: cls || '' });
                        return;
                    }
                } catch (_) { }
                try { console.log('[floorplan-export]', msg); } catch (_) { }
            }

            function _isNum(x) { return typeof x === 'number' && Number.isFinite(x); }
            function _num(x) { var n = Number(x); return Number.isFinite(n) ? n : null; }

            function _downloadBlob(filename, blob) {
                try {
                    var u = URL.createObjectURL(blob);
                    var a = document.createElement('a');
                    a.href = u;
                    a.download = filename;
                    a.style.display = 'none';
                    document.body.appendChild(a);
                    a.click();
                    setTimeout(function () { try { URL.revokeObjectURL(u); } catch (_) { } try { a.remove(); } catch (_) { } }, 0);
                    return true;
                } catch (e) {
                    console.error('[floorplan-export] download failed', e);
                    return false;
                }
            }

            function _downloadText(filename, text, mime) {
                return _downloadBlob(filename, new Blob([String(text)], { type: mime || 'application/octet-stream' }));
            }

            function _downloadBytes(filename, bytes, mime) {
                var u8 = (bytes instanceof Uint8Array) ? bytes : new Uint8Array(bytes);
                return _downloadBlob(filename, new Blob([u8], { type: mime || 'application/octet-stream' }));
            }

            function collectBlocksFromSwfMap(map, opts) {
                opts = opts || {};
                if (!map || !map.layers) throw new Error('swf_map not ready');
                var blocks = [];
                var layerIds = Object.keys(map.layers || {});
                for (var i = 0; i < layerIds.length; i++) {
                    var id = String(layerIds[i]);
                    var layer = map.layers[id];
                    if (!layer || !layer.attributes || !layer.attributes.data) continue;

                    var alias = (layer.attributes.data.alias != null && String(layer.attributes.data.alias).trim())
                        ? String(layer.attributes.data.alias).trim()
                        : id;

                    var feature_options = (layer.attributes.data.feature_options && typeof layer.attributes.data.feature_options === 'object')
                        ? layer.attributes.data.feature_options
                        : {};

                    var geo = null;
                    try {
                        if (typeof map.export_layer === 'function') {
                            geo = map.export_layer({ layer: id, ignorePublic: (opts.ignorePublic !== false) });
                        }
                    } catch (_) { geo = null; }

                    if (!geo || typeof geo !== 'object') geo = { type: 'FeatureCollection', features: [] };
                    if (!Array.isArray(geo.features)) geo.features = [];

                    if (!opts.includeEmptyLayers && geo.features.length === 0) continue;

                    blocks.push({
                        id: id,
                        name: alias,
                        settings: { alias: alias, feature_options: feature_options },
                        json: geo
                    });
                }
                return blocks;
            }

            function getBaseImageFromSwfMap(map) {
                try {
                    var base = map && map.base_image && map.base_image.base ? map.base_image.base : null;
                    if (!base) return null;

                    var d = (base.attributes && base.attributes.data) ? base.attributes.data : {};
                    var url = (typeof base._url === 'string' && base._url) ? base._url
                        : (typeof d.image === 'string' && d.image) ? d.image
                        : (typeof d.url === 'string' && d.url) ? d.url
                        : null;

                    var x = _num(d.x != null ? d.x : d.base_image_x);
                    var y = _num(d.y != null ? d.y : d.base_image_y);
                    var w = _num(d.width != null ? d.width : d.base_image_width);
                    var h = _num(d.height != null ? d.height : d.base_image_height);
                    var rot = _num(d.rotation != null ? d.rotation : d.base_image_rotation) || 0;

                    if (!url || x == null || y == null || w == null || h == null) return null;
                    return { url: String(url), x: x, y: y, w: w, h: h, rot: rot };
                } catch (_) {
                    return null;
                }
            }

            /* ---------------- geometry helpers ---------------- */
            function _rings(g) {
                if (!g || typeof g !== 'object') return [];
                var t = g.type, c = g.coordinates;
                if (t === 'Polygon' && Array.isArray(c) && Array.isArray(c[0])) return [_norm(c[0])];
                if (t === 'MultiPolygon' && Array.isArray(c)) {
                    var out = [];
                    for (var i = 0; i < c.length; i++) {
                        var p = c[i];
                        if (Array.isArray(p) && Array.isArray(p[0])) out.push(_norm(p[0]));
                    }
                    return out;
                }
                return [];
            }

            function _norm(r) {
                var out = [];
                for (var i = 0; i < (r || []).length; i++) {
                    var p = r[i];
                    if (Array.isArray(p) && p.length >= 2) out.push([Number(p[0]), Number(p[1])]);
                }
                if (out.length > 2) {
                    var a = out[0], b = out[out.length - 1];
                    if (a[0] === b[0] && a[1] === b[1]) out.pop();
                }
                return out;
            }

            /* ---------------- color helpers ---------------- */
            function _hex2rgb(s) {
                if (!s || typeof s !== 'string') return null;
                var m = s.trim().match(/^#?([0-9A-Fa-f]{6})$/);
                if (!m) return null;
                var v = parseInt(m[1], 16);
                return [(v >> 16) & 255, (v >> 8) & 255, v & 255];
            }

            function _clamp(v, lo, hi) { return Math.min(hi, Math.max(lo, v)); }

            function _fmt(x) {
                var v = Math.round((Number(x) + 1e-9) * 100) / 100;
                var s = (Math.abs(v - Math.round(v)) < 1e-9) ? String(Math.round(v)) : v.toFixed(2);
                return s.replace('.', ',').replace(/,00$/, '');
            }

                        /* ---------------- open-edge label helpers (DXF + PDF) ---------------- */
            function _len2(ax, ay) { return ax * ax + ay * ay; }
            function _dot(ax, ay, bx, by) { return ax * bx + ay * by; }
            function _cross(ax, ay, bx, by) { return ax * by - ay * bx; }

            function _polyCentroid(pts) {
                // polygon centroid in mm; fallback to vertex average on degenerate polygons
                if (!pts || pts.length < 3) return [0, 0];
                var area2 = 0;
                var cx = 0, cy = 0;
                for (var i = 0; i < pts.length; i++) {
                    var p0 = pts[i];
                    var p1 = pts[(i + 1) % pts.length];
                    var x0 = Number(p0[0]) || 0;
                    var y0 = Number(p0[1]) || 0;
                    var x1 = Number(p1[0]) || 0;
                    var y1 = Number(p1[1]) || 0;
                    var f = x0 * y1 - x1 * y0;
                    area2 += f;
                    cx += (x0 + x1) * f;
                    cy += (y0 + y1) * f;
                }
                if (Math.abs(area2) < 1e-9) {
                    var sx = 0, sy = 0;
                    for (var j = 0; j < pts.length; j++) { sx += Number(pts[j][0]) || 0; sy += Number(pts[j][1]) || 0; }
                    return [sx / pts.length, sy / pts.length];
                }
                cx /= (3 * area2);
                cy /= (3 * area2);
                if (!isFinite(cx) || !isFinite(cy)) {
                    var sx2 = 0, sy2 = 0;
                    for (var k = 0; k < pts.length; k++) { sx2 += Number(pts[k][0]) || 0; sy2 += Number(pts[k][1]) || 0; }
                    return [sx2 / pts.length, sy2 / pts.length];
                }
                return [cx, cy];
            }

            function _segOverlapCollinear(a, b, c, d, tol) {
                // segments ab and cd in mm. return true if collinear & overlap > tol
                var abx = b[0] - a[0], aby = b[1] - a[1];
                var acx = c[0] - a[0], acy = c[1] - a[1];
                var adx = d[0] - a[0], ady = d[1] - a[1];
                var lab = Math.sqrt(_len2(abx, aby));
                if (lab < tol) return false;

                var distC = Math.abs(_cross(abx, aby, acx, acy)) / lab;
                var distD = Math.abs(_cross(abx, aby, adx, ady)) / lab;
                if (distC > tol || distD > tol) return false;

                // project onto ab unit
                var ux = abx / lab, uy = aby / lab;
                var t0 = 0, t1 = lab;
                var tc = _dot(c[0] - a[0], c[1] - a[1], ux, uy);
                var td = _dot(d[0] - a[0], d[1] - a[1], ux, uy);
                var umin = Math.min(tc, td);
                var umax = Math.max(tc, td);
                var ov = Math.min(t1, umax) - Math.max(t0, umin);
                return ov > tol;
            }

            function _collectOpenEdgeLabels(allPolys, tolMm, padMm) {
                // allPolys: [{polyIdx, ringsMM:[[...]], centroid:[x,y]}]
                // returns Map(polyIdx -> [{xmm, ymm, rotDeg, text, kind}])
                tolMm = (isFinite(Number(tolMm)) ? Number(tolMm) : 1.0);
                padMm = (isFinite(Number(padMm)) ? Number(padMm) : 200);

                var centroidByPoly = new Map();
                for (var pi = 0; pi < (allPolys || []).length; pi++) {
                    var p0 = allPolys[pi];
                    if (p0 && p0.polyIdx != null && p0.centroid) centroidByPoly.set(p0.polyIdx, p0.centroid);
                }

                var segs = []; // {polyIdx, a:[x,y], b:[x,y], dx,dy,len, mid:[x,y], bbox:[minx,miny,maxx,maxy]}
                for (var p = 0; p < (allPolys || []).length; p++) {
                    var poly = allPolys[p];
                    var rings = poly && poly.ringsMM ? poly.ringsMM : [];
                    if (!rings.length) continue;
                    var outer = rings[0];
                    if (!outer || outer.length < 3) continue;
                    for (var i = 0; i < outer.length; i++) {
                        var a = outer[i];
                        var b = outer[(i + 1) % outer.length];
                        var dx = b[0] - a[0], dy = b[1] - a[1];
                        var len = Math.sqrt(dx * dx + dy * dy);
                        if (!(len > tolMm)) continue;
                        var minx = Math.min(a[0], b[0]), miny = Math.min(a[1], b[1]);
                        var maxx = Math.max(a[0], b[0]), maxy = Math.max(a[1], b[1]);
                        segs.push({
                            polyIdx: poly.polyIdx,
                            a: a, b: b, dx: dx, dy: dy, len: len,
                            mid: [(a[0] + b[0]) / 2, (a[1] + b[1]) / 2],
                            bbox: [minx, miny, maxx, maxy]
                        });
                    }
                }

                // spatial hash
                var cell = Math.max(50, padMm); // mm
                var grid = new Map();
                function addToGrid(si) {
                    var s = segs[si];
                    var bb = s.bbox;
                    var x0 = Math.floor(bb[0] / cell), x1 = Math.floor(bb[2] / cell);
                    var y0 = Math.floor(bb[1] / cell), y1 = Math.floor(bb[3] / cell);
                    for (var xi = x0; xi <= x1; xi++) {
                        for (var yi = y0; yi <= y1; yi++) {
                            var k = xi + ',' + yi;
                            var arr = grid.get(k);
                            if (!arr) { arr = []; grid.set(k, arr); }
                            arr.push(si);
                        }
                    }
                }
                for (var si = 0; si < segs.length; si++) addToGrid(si);

                var touching = new Array(segs.length);
                for (var t = 0; t < touching.length; t++) touching[t] = false;

                for (var i2 = 0; i2 < segs.length; i2++) {
                    var s2 = segs[i2];
                    var bb2 = s2.bbox;
                    var x0e = Math.floor((bb2[0] - tolMm) / cell), x1e = Math.floor((bb2[2] + tolMm) / cell);
                    var y0e = Math.floor((bb2[1] - tolMm) / cell), y1e = Math.floor((bb2[3] + tolMm) / cell);

                    var cand = new Set();
                    for (var xi2 = x0e; xi2 <= x1e; xi2++) {
                        for (var yi2 = y0e; yi2 <= y1e; yi2++) {
                            var k2 = xi2 + ',' + yi2;
                            var arr2 = grid.get(k2);
                            if (arr2) for (var q = 0; q < arr2.length; q++) cand.add(arr2[q]);
                        }
                    }

                    cand.forEach(function (j) {
                        if (j === i2) return;
                        var t2 = segs[j];
                        if (t2.polyIdx === s2.polyIdx) return;
                        if (_segOverlapCollinear(s2.a, s2.b, t2.a, t2.b, tolMm)) {
                            touching[i2] = true;
                            touching[j] = true;
                        }
                    });
                }

                var out = new Map();
                for (var kidx = 0; kidx < segs.length; kidx++) {
                    if (touching[kidx]) continue;
                    var s3 = segs[kidx];
                    var cent = centroidByPoly.get(s3.polyIdx);
                    if (!cent) continue;

                    var mid = s3.mid;
                    // normal (perp) to segment
                    var nx = -s3.dy;
                    var ny = s3.dx;
                    var toCx = cent[0] - mid[0];
                    var toCy = cent[1] - mid[1];
                    // if normal points toward centroid, flip it to point outward
                    if (toCx * nx + toCy * ny > 0) { nx = -nx; ny = -ny; }

                    var nlen = Math.sqrt(nx * nx + ny * ny);
                    if (!(nlen > 1e-9)) continue;
                    nx /= nlen; ny /= nlen;

                    var off = padMm * (Math.abs(s3.dx) < Math.abs(s3.dy) ? 1.35 : 1.05);
                    var xmm = mid[0] + nx * off;
                    var ymm = mid[1] + ny * off;
                    var rot = Math.atan2(s3.dy, s3.dx) * 180 / Math.PI;
                    var txt = _fmt(s3.len / 1000) + ' m';

                    var arr3 = out.get(s3.polyIdx);
                    if (!arr3) { arr3 = []; out.set(s3.polyIdx, arr3); }
                    arr3.push({ xmm: xmm, ymm: ymm, rotDeg: rot, text: txt, kind: 'openEdge' });
                }

                return out;
            }

            /* =====================================================================
               DXF builder (copied + adapted from the userscript, no external deps)
               ===================================================================== */
            function buildDXF(blocks, opts) {
                opts = opts || {};
                var recenter = (opts.recenter === 'min') ? 'min' : 'none';
                var pad = Number(opts.labelPadMM != null ? opts.labelPadMM : 200);
                var tol = Number(opts.tolMM != null ? opts.tolMM : 1.0);
                if (!isFinite(tol) || tol <= 0) tol = 1.0;

                var feats = [];
                var layers = new Set(['0']);

                for (var bi = 0; bi < blocks.length; bi++) {
                    var blk = blocks[bi];
                    var alias = _sanitizeLayer((blk && blk.settings && blk.settings.alias) || blk.name || blk.id || 'layer');
                    var arr = ((blk && blk.json && blk.json.features) || []).filter(function (f) { return f && f.geometry; });
                    for (var fi = 0; fi < arr.length; fi++) feats.push([alias, arr[fi], (blk && blk.settings) || {}]);
                    layers.add(alias);
                    layers.add(alias + '__fill');
                    layers.add(alias + '__text');
                    layers.add(alias + '__dims');     // open-edge lengths
                    layers.add(alias + '__surface');  // surface labels
                }
                if (!feats.length) throw new Error('no features');

                var minx = Infinity, miny = Infinity;
                if (recenter === 'min') {
                    for (var i = 0; i < feats.length; i++) {
                        var f = feats[i][1];
                        var rs = _rings(f.geometry);
                        for (var ri = 0; ri < rs.length; ri++) {
                            var ring = rs[ri];
                            for (var pi = 0; pi < ring.length; pi++) {
                                var xy = ring[pi];
                                var x = xy[0], y = xy[1];
                                if (x < minx) minx = x;
                                if (y < miny) miny = y;
                            }
                        }
                    }
                    if (!isFinite(minx)) { minx = 0; miny = 0; }
                } else { minx = 0; miny = 0; }

                var next = 0x100;
                function H() { return (next++).toString(16).toUpperCase(); }

                var HAND = {
                    brModel: H(), brPaper: H(), blockModel: H(), endblkModel: H(), blockPaper: H(), endblkPaper: H(),
                    dictRoot: H(), dictLayouts: H(), layoutModel: H(), layoutPaper: H(), entryLType: H(), entryStyle: H(), entryAppId: H(), entryDimstyle: H()
                };

                var LAYER_HAND = {};
                layers.forEach(function (ln) { LAYER_HAND[ln] = H(); });

                // precompute open-edge labels for ALL polygons (touching suppression)
                var allPolys = [];
                for (var ai = 0; ai < feats.length; ai++) {
                    var ff = feats[ai][1];
                    var rsA = _rings(ff.geometry);
                    if (!rsA.length) continue;

                    var ringsMM = [];
                    for (var rA = 0; rA < rsA.length; rA++) {
                        var ringA = rsA[rA];
                        var ptsA = [];
                        for (var pA = 0; pA < ringA.length; pA++) {
                            ptsA.push([(ringA[pA][0] - minx) * 1000, (ringA[pA][1] - miny) * 1000]);
                        }
                        if (ptsA.length >= 3) ringsMM.push(ptsA);
                    }
                    if (!ringsMM.length) continue;

                    var outer = ringsMM[0];
                    var centroid = _polyCentroid(outer);
                    allPolys.push({ polyIdx: ai, ringsMM: ringsMM, centroid: centroid });
                }
                var openEdgeLabels = _collectOpenEdgeLabels(allPolys, tol, pad);

                var ENT = [];
                for (var ei = 0; ei < feats.length; ei++) {
                    var alias0 = feats[ei][0];
                    var feat = feats[ei][1];
                    var settings = feats[ei][2];

                    var rs0 = _rings(feat.geometry);
                    if (!rs0.length) continue;

                    var props = feat.properties || {};
                    var fo = Object.assign({}, (settings && settings.feature_options) || {}, (props.feature_options) || {}, (props.feature_options_override) || {});
                    var colO = _hex2rgb(fo.color) || [0, 0, 0];
                    var colF = _hex2rgb(fo.fillColor) || colO;
                    var colT = _hex2rgb(fo.label_color) || colO;

                    var L1 = alias0, L2 = alias0 + '__fill', LT = alias0 + '__text', LD = alias0 + '__dims', LS = alias0 + '__surface';

                    var xmin = Infinity, ymin = Infinity, xmax = -Infinity, ymax = -Infinity;

                    for (var rsi = 0; rsi < rs0.length; rsi++) {
                        var ring0 = rs0[rsi];
                        var pts = ring0.map(function (p) { return [(p[0] - minx) * 1000, (p[1] - miny) * 1000]; });
                        if (pts.length < 3) continue;
                        ENT.push(_entLWP(H(), HAND.brModel, L1, pts, true, colO));
                        ENT.push(_entHATCH(H(), HAND.brModel, L2, pts, colF));
                        for (var pi2 = 0; pi2 < pts.length; pi2++) {
                            var x2 = pts[pi2][0], y2 = pts[pi2][1];
                            if (x2 < xmin) xmin = x2;
                            if (y2 < ymin) ymin = y2;
                            if (x2 > xmax) xmax = x2;
                            if (y2 > ymax) ymax = y2;
                        }
                    }
                    if (!isFinite(xmin)) continue;

                    var padLocal = Math.min(pad, (xmax - xmin) * 0.25, (ymax - ymin) * 0.25);
                    var wrapW = Math.max(1, (xmax - xmin) - 2 * padLocal);

                    var name = props.name ? String(props.name) : '';
                    var cust = props.customer_name ? String(props.customer_name) : '';

                    if (name) ENT.push(_entMTEXT(H(), HAND.brModel, LT, [xmin + padLocal, ymax - padLocal], 300, wrapW, 1, colT), _entTxt(name));
                    if (cust) ENT.push(_entMTEXT(H(), HAND.brModel, LT, [(xmin + xmax) / 2, (ymin + ymax) / 2], 250, wrapW, 5, colT), _entTxt(cust));

                    // surface label (bottom-right), ASCII "m2" for CAD compatibility
                    var wM = _isNum(props.width) ? Number(props.width) : (xmax - xmin) / 1000;
                    var hM = _isNum(props.height) ? Number(props.height) : (ymax - ymin) / 1000;
                    var sM = _isNum(props.surface) ? Number(props.surface) : (_isNum(props.area) ? Number(props.area) : (wM * hM));
                    var surfaceText = _fmt(sM) + ' m2';
                    ENT.push(_entMTEXT(H(), HAND.brModel, LS, [xmax - padLocal, ymin + padLocal], 250, 0, 9, colT), _entTxt(surfaceText));

                    // open-side edge lengths (only edges not touching another polygon)
                    var labs = openEdgeLabels.get(ei);
                    if (labs && labs.length) {
                        for (var li = 0; li < labs.length; li++) {
                            var lab = labs[li];
                            ENT.push(_entMTEXT(H(), HAND.brModel, LD, [lab.xmm, lab.ymm], 220, 0, 5, colT, 0), _entTxt(lab.text));
                        }
                    }
                }

                var handseed = (next + 0x100).toString(16).toUpperCase();

                return [
                    _DXF_HEADER(handseed),
                    _DXF_TABLES({ HAND: HAND, LAYER_HAND: LAYER_HAND, layers: Array.from(layers) }),
                    _DXF_BLOCKS(HAND),
                    '0\nSECTION\n2\nENTITIES\n', ENT.join(''), '0\nENDSEC\n',
                    _DXF_OBJECTS(HAND),
                    '0\nEOF\n'
                ].join('');
            }

            function _sanitizeLayer(s) {
                return String(s || 'layer')
                    .replace(/[<>\/\\\?":;\*\|\=,\[\]`]/g, '_')
                    .replace(/\s+/g, '_')
                    .slice(0, 255);
            }

            function _prec(n) { return (Math.round(Number(n) * 1000) / 1000).toString(); }
            function _trueColor(rgb) { return (rgb[0] << 16) | (rgb[1] << 8) | rgb[2]; }

            function _DXF_HEADER(handseed) {
                return '0\nSECTION\n2\nHEADER\n'
                    + '9\n$ACADVER\n1\nAC1027\n'
                    + '9\n$INSUNITS\n70\n4\n'
                    + '9\n$CLAYER\n8\n0\n'
                    + '9\n$HANDSEED\n5\n' + handseed + '\n'
                    + '0\nENDSEC\n';
            }

            function _DXF_TABLES(ctx) {
                var HAND = ctx.HAND, LAYER_HAND = ctx.LAYER_HAND, layers = ctx.layers || [];
                var s = '0\nSECTION\n2\nTABLES\n';

                s += '0\nTABLE\n2\nVPORT\n70\n1\n'
                    + '0\nVPORT\n5\n2\n100\nAcDbSymbolTableRecord\n100\nAcDbViewportTableRecord\n2\n*ACTIVE\n70\n0\n10\n0\n20\n0\n11\n1\n21\n1\n12\n0\n22\n0\n'
                    + '0\nENDTAB\n';

                s += '0\nTABLE\n2\nLTYPE\n70\n1\n'
                    + '0\nLTYPE\n5\n' + HAND.entryLType + '\n100\nAcDbSymbolTableRecord\n100\nAcDbLinetypeTableRecord\n2\nCONTINUOUS\n70\n0\n3\nSolid line\n72\n65\n73\n0\n40\n0\n'
                    + '0\nENDTAB\n';

                s += '0\nTABLE\n2\nSTYLE\n70\n1\n'
                    + '0\nSTYLE\n5\n' + HAND.entryStyle + '\n100\nAcDbSymbolTableRecord\n100\nAcDbTextStyleTableRecord\n2\nSTANDARD\n70\n0\n40\n0\n41\n1\n50\n0\n71\n0\n42\n0\n3\nArial\n4\n\n'
                    + '0\nENDTAB\n';

                var L = Array.from(new Set(['0'].concat(layers)));
                s += '0\nTABLE\n2\nLAYER\n70\n' + L.length + '\n';
                for (var i = 0; i < L.length; i++) {
                    var ln = L[i];
                    s += '0\nLAYER\n5\n' + LAYER_HAND[ln] + '\n100\nAcDbSymbolTableRecord\n100\nAcDbLayerTableRecord\n2\n' + ln + '\n70\n0\n62\n7\n6\nCONTINUOUS\n';
                }
                s += '0\nENDTAB\n';

                s += '0\nTABLE\n2\nVIEW\n70\n0\n0\nENDTAB\n';
                s += '0\nTABLE\n2\nUCS\n70\n0\n0\nENDTAB\n';

                s += '0\nTABLE\n2\nAPPID\n70\n1\n'
                    + '0\nAPPID\n5\n' + HAND.entryAppId + '\n100\nAcDbSymbolTableRecord\n100\nAcDbRegAppTableRecord\n2\nACAD\n70\n0\n'
                    + '0\nENDTAB\n';

                s += '0\nTABLE\n2\nDIMSTYLE\n70\n1\n'
                    + '0\nDIMSTYLE\n5\n' + HAND.entryDimstyle + '\n100\nAcDbSymbolTableRecord\n100\nAcDbDimStyleTableRecord\n2\nSTANDARD\n70\n0\n'
                    + '0\nENDTAB\n';

                s += '0\nTABLE\n2\nBLOCK_RECORD\n70\n2\n'
                    + '0\nBLOCK_RECORD\n5\n' + HAND.brModel + '\n100\nAcDbSymbolTableRecord\n100\nAcDbBlockTableRecord\n2\n*Model_Space\n70\n0\n'
                    + '0\nBLOCK_RECORD\n5\n' + HAND.brPaper + '\n100\nAcDbSymbolTableRecord\n100\nAcDbBlockTableRecord\n2\n*Paper_Space\n70\n0\n'
                    + '0\nENDTAB\n';

                s += '0\nENDSEC\n';
                return s;
            }

            function _DXF_BLOCKS(HAND) {
                var s = '0\nSECTION\n2\nBLOCKS\n';
                s += '0\nBLOCK\n5\n' + HAND.blockModel + '\n330\n' + HAND.brModel + '\n100\nAcDbEntity\n8\n0\n100\nAcDbBlockBegin\n2\n*Model_Space\n70\n0\n10\n0\n20\n0\n30\n0\n3\n*Model_Space\n1\n\n';
                s += '0\nENDBLK\n5\n' + HAND.endblkModel + '\n330\n' + HAND.brModel + '\n100\nAcDbEntity\n8\n0\n100\nAcDbBlockEnd\n';
                s += '0\nBLOCK\n5\n' + HAND.blockPaper + '\n330\n' + HAND.brPaper + '\n100\nAcDbEntity\n8\n0\n100\nAcDbBlockBegin\n2\n*Paper_Space\n70\n0\n10\n0\n20\n0\n30\n0\n3\n*Paper_Space\n1\n\n';
                s += '0\nENDBLK\n5\n' + HAND.endblkPaper + '\n330\n' + HAND.brPaper + '\n100\nAcDbEntity\n8\n0\n100\nAcDbBlockEnd\n';
                s += '0\nENDSEC\n';
                return s;
            }

            function _DXF_OBJECTS(HAND) {
                var s = '0\nSECTION\n2\nOBJECTS\n';
                s += '0\nDICTIONARY\n5\n' + HAND.dictRoot + '\n100\nAcDbDictionary\n3\nACAD_LAYOUT\n350\n' + HAND.dictLayouts + '\n';
                s += '0\nDICTIONARY\n5\n' + HAND.dictLayouts + '\n100\nAcDbDictionary\n3\nModel\n350\n' + HAND.layoutModel + '\n3\nLayout1\n350\n' + HAND.layoutPaper + '\n';
                s += '0\nLAYOUT\n5\n' + HAND.layoutModel + '\n100\nAcDbPlotSettings\n100\nAcDbLayout\n1\nModel\n70\n1\n71\n0\n10\n0\n20\n0\n11\n420\n21\n297\n12\n0\n22\n0\n32\n0\n340\n' + HAND.brModel + '\n';
                s += '0\nLAYOUT\n5\n' + HAND.layoutPaper + '\n100\nAcDbPlotSettings\n100\nAcDbLayout\n1\nLayout1\n70\n1\n71\n1\n10\n0\n20\n0\n11\n420\n21\n297\n12\n0\n22\n0\n32\n0\n340\n' + HAND.brPaper + '\n';
                s += '0\nENDSEC\n';
                return s;
            }

            function _entLWP(h, owner, layer, pts, closed, rgb) {
                var s = '0\nLWPOLYLINE\n5\n' + h + '\n330\n' + owner + '\n100\nAcDbEntity\n8\n' + layer + '\n';
                if (rgb) s += '420\n' + _trueColor(rgb) + '\n';
                s += '100\nAcDbPolyline\n90\n' + pts.length + '\n70\n' + (closed ? 1 : 0) + '\n';
                for (var i = 0; i < pts.length; i++) s += '10\n' + _prec(pts[i][0]) + '\n20\n' + _prec(pts[i][1]) + '\n';
                return s;
            }

            function _entHATCH(h, owner, layer, pts, rgb) {
                var s = '0\nHATCH\n5\n' + h + '\n330\n' + owner + '\n100\nAcDbEntity\n8\n' + layer + '\n';
                if (rgb) s += '420\n' + _trueColor(rgb) + '\n';
                s += '100\nAcDbHatch\n10\n0\n20\n0\n30\n0\n210\n0\n220\n0\n230\n1\n2\nSOLID\n70\n1\n71\n0\n91\n1\n';
                s += '92\n2\n72\n1\n73\n1\n93\n' + pts.length + '\n';
                for (var i = 0; i < pts.length; i++) s += '10\n' + _prec(pts[i][0]) + '\n20\n' + _prec(pts[i][1]) + '\n42\n0\n';
                s += '97\n1\n10\n' + _prec(pts[0][0]) + '\n20\n' + _prec(pts[0][1]) + '\n';
                return s;
            }

            function _entMTEXT(h, owner, layer, ins, height, width, attach, rgb, rotDeg) {
                var s = '0\nMTEXT\n5\n' + h + '\n330\n' + owner + '\n100\nAcDbEntity\n8\n' + layer + '\n';
                if (rgb) s += '420\n' + _trueColor(rgb) + '\n';
                s += '100\nAcDbMText\n10\n' + _prec(ins[0]) + '\n20\n' + _prec(ins[1]) + '\n30\n0\n40\n' + _prec(height) + '\n';
                if (isFinite(rotDeg)) s += '50\n' + _prec(rotDeg) + '\n';
                if (width > 0) s += '41\n' + _prec(width) + '\n';
                s += '71\n' + (attach | 0) + '\n7\nSTANDARD\n';
                return s;
            }

            function _entTxt(text) { return '1\n' + String(text).replace(/\r?\n/g, '\\P') + '\n'; }

            /* =====================================================================
               PDF builder (rasterized, standalone PDF writer, no jsPDF)
               ===================================================================== */
            function _loadImage(url) {
                return new Promise(function (resolve, reject) {
                    try {
                        var im = new Image();
                        try { im.crossOrigin = 'anonymous'; } catch (_) { }
                        im.onload = function () { resolve(im); };
                        im.onerror = function () { reject(new Error('image load failed')); };
                        im.src = String(url);
                    } catch (e) { reject(e); }
                });
            }

            function _rgba(rgb, a) {
                if (!rgb) return 'rgba(0,0,0,' + String(a != null ? a : 1) + ')';
                var aa = (a == null || !isFinite(a)) ? 1 : Math.max(0, Math.min(1, Number(a)));
                return 'rgba(' + rgb[0] + ',' + rgb[1] + ',' + rgb[2] + ',' + aa + ')';
            }

            function _canvasToJpegBytes(canvas, quality) {
                return new Promise(function (resolve, reject) {
                    try {
                        canvas.toBlob(function (blob) {
                            if (!blob) { reject(new Error('canvas.toBlob returned null')); return; }
                            blob.arrayBuffer().then(function (ab) {
                                resolve(new Uint8Array(ab));
                            }).catch(reject);
                        }, 'image/jpeg', (typeof quality === 'number' ? quality : 0.92));
                    } catch (e) { reject(e); }
                });
            }

            function _concatU8(parts) {
                var total = 0;
                for (var i = 0; i < parts.length; i++) total += parts[i].length;
                var out = new Uint8Array(total);
                var off = 0;
                for (var j = 0; j < parts.length; j++) { out.set(parts[j], off); off += parts[j].length; }
                return out;
            }

            function _enc(s) { return new TextEncoder().encode(String(s)); }
            function _pad10(n) { var s = String(n); while (s.length < 10) s = '0' + s; return s; }

            function _buildPdfFromJpeg(jpegBytes, pageWmm, pageHmm, imgWpx, imgHpx) {
                var ptPerMm = 72 / 25.4;
                var pageWpt = pageWmm * ptPerMm;
                var pageHpt = pageHmm * ptPerMm;

                var offsets = [0]; // xref entry 0
                var chunks = [];
                var len = 0;

                function writeU8(u8) { chunks.push(u8); len += u8.length; }
                function writeStr(str) { writeU8(_enc(str)); }

                function beginObj(id) {
                    offsets[id] = len;
                    writeStr(id + ' 0 obj\n');
                }
                function endObj() { writeStr('endobj\n'); }

                // Header
                writeStr('%PDF-1.4\n');
                writeU8(new Uint8Array([0x25, 0xE2, 0xE3, 0xCF, 0xD3, 0x0A]));

                // 1: Catalog
                beginObj(1);
                writeStr('<< /Type /Catalog /Pages 2 0 R >>\n');
                endObj();

                // 2: Pages
                beginObj(2);
                writeStr('<< /Type /Pages /Kids [3 0 R] /Count 1 >>\n');
                endObj();

                // 3: Page
                beginObj(3);
                writeStr('<< /Type /Page /Parent 2 0 R\n');
                writeStr('   /MediaBox [0 0 ' + pageWpt.toFixed(3) + ' ' + pageHpt.toFixed(3) + ']\n');
                writeStr('   /Resources << /XObject << /Im0 4 0 R >> /ProcSet [/PDF /ImageC] >>\n');
                writeStr('   /Contents 5 0 R >>\n');
                endObj();

                // 4: Image XObject
                beginObj(4);
                writeStr('<< /Type /XObject /Subtype /Image\n');
                writeStr('   /Width ' + Math.max(1, (imgWpx | 0)) + '\n');
                writeStr('   /Height ' + Math.max(1, (imgHpx | 0)) + '\n');
                writeStr('   /ColorSpace /DeviceRGB\n');
                writeStr('   /BitsPerComponent 8\n');
                writeStr('   /Filter /DCTDecode\n');
                writeStr('   /Length ' + jpegBytes.length + ' >>\n');
                writeStr('stream\n');
                writeU8(jpegBytes);
                writeStr('\nendstream\n');
                endObj();

                // 5: Content stream (draw image to fill page)
                var content = 'q\n' +
                    pageWpt.toFixed(3) + ' 0 0 ' + pageHpt.toFixed(3) + ' 0 0 cm\n' +
                    '/Im0 Do\n' +
                    'Q\n';
                var contentBytes = _enc(content);

                beginObj(5);
                writeStr('<< /Length ' + contentBytes.length + ' >>\n');
                writeStr('stream\n');
                writeU8(contentBytes);
                writeStr('endstream\n');
                endObj();

                // xref
                var xrefStart = len;
                var size = 6; // objects 0..5
                writeStr('xref\n0 ' + size + '\n');
                writeStr('0000000000 65535 f \n');
                for (var oid = 1; oid < size; oid++) {
                    writeStr(_pad10(offsets[oid] || 0) + ' 00000 n \n');
                }

                // trailer
                writeStr('trailer\n<< /Size ' + size + ' /Root 1 0 R >>\n');
                writeStr('startxref\n' + xrefStart + '\n%%EOF\n');

                return _concatU8(chunks);
            }

            function _wrapText(ctx, text, maxW) {
                text = String(text || '').replace(/\s+/g, ' ').trim();
                if (!text) return [''];
                var words = text.split(' ');
                var lines = [];
                var cur = '';

                function pushCur() { if (cur) lines.push(cur); cur = ''; }

                for (var i = 0; i < words.length; i++) {
                    var w = words[i];
                    if (!w) continue;
                    var test = cur ? (cur + ' ' + w) : w;
                    if (ctx.measureText(test).width <= maxW || !cur) {
                        cur = test;
                    } else {
                        pushCur();
                        // long single word fallback
                        if (ctx.measureText(w).width <= maxW) {
                            cur = w;
                        } else {
                            var chunk = '';
                            for (var c = 0; c < w.length; c++) {
                                var t = chunk + w[c];
                                if (ctx.measureText(t).width <= maxW || !chunk) {
                                    chunk = t;
                                } else {
                                    lines.push(chunk);
                                    chunk = w[c];
                                }
                            }
                            cur = chunk;
                        }
                    }
                }
                pushCur();
                return lines.length ? lines : [''];
            }

            function _clampLines(ctx, lines, maxLines, maxW) {
                if (!Array.isArray(lines)) lines = [String(lines || '')];
                if (lines.length <= maxLines) return lines;

                lines = lines.slice(0, maxLines);
                var last = String(lines[lines.length - 1] || '').trim();
                if (!last.endsWith('…')) last += '…';
                while (last.length > 1 && ctx.measureText(last).width > maxW) {
                    last = last.slice(0, -2).trim() + '…';
                }
                lines[lines.length - 1] = last;
                return lines;
            }

            function _fitTextBox(ctx, text, boxW, boxH, basePx, minPx, maxLines) {
                text = String(text || '').trim();
                if (!text) text = ' ';
                boxW = Math.max(2, Number(boxW) || 2);
                boxH = Math.max(2, Number(boxH) || 2);
                maxLines = (typeof maxLines === 'number' && maxLines > 0) ? maxLines : 6;

                var fontPx = Math.max(minPx, basePx);
                var tries = 0;
                for (; tries < 220; tries++) {
                    ctx.font = fontPx.toFixed(3) + 'px Helvetica, Arial, sans-serif';
                    var lines = _wrapText(ctx, text, boxW);
                    lines = _clampLines(ctx, lines, maxLines, boxW);

                    var maxW = 0;
                    for (var i = 0; i < lines.length; i++) maxW = Math.max(maxW, ctx.measureText(lines[i]).width);

                    var lineH = fontPx * 1.15;
                    var h = lineH * Math.max(1, lines.length);

                    if (maxW <= boxW && h <= boxH) return { fontPx: fontPx, lines: lines, lineH: lineH, heightPx: h };

                    var tooWide = (maxW > boxW) ? (maxW / boxW) : 1;
                    var tooTall = (h > boxH) ? (h / boxH) : 1;
                    var ratio = Math.max(tooWide, tooTall);

                    if (fontPx <= minPx + 0.01) break;
                    fontPx = Math.max(minPx, fontPx / Math.min(1.18, ratio));
                }

                ctx.font = minPx.toFixed(3) + 'px Helvetica, Arial, sans-serif';
                var lines2 = _wrapText(ctx, text, boxW);
                lines2 = _clampLines(ctx, lines2, maxLines, boxW);
                var lineH2 = minPx * 1.15;
                return { fontPx: minPx, lines: lines2, lineH: lineH2, heightPx: lineH2 * Math.max(1, lines2.length) };
            }

            function _fitSingleLine(ctx, text, boxW, boxH, basePx, minPx) {
                text = String(text || '').replace(/\s+/g, ' ').trim();
                if (!text) text = ' ';
                boxW = Math.max(2, Number(boxW) || 2);
                boxH = Math.max(2, Number(boxH) || 2);

                var fontPx = Math.max(minPx, basePx);
                for (var tries = 0; tries < 140; tries++) {
                    ctx.font = fontPx.toFixed(3) + 'px Helvetica, Arial, sans-serif';
                    var w = ctx.measureText(text).width;
                    var h = fontPx * 1.15;
                    if (w <= boxW && h <= boxH) return { fontPx: fontPx, text: text, heightPx: h };

                    var ratioW = (w > boxW) ? (w / boxW) : 1;
                    var ratioH = (h > boxH) ? (h / boxH) : 1;
                    var ratio = Math.max(ratioW, ratioH);

                    if (fontPx <= minPx + 0.01) break;
                    fontPx = Math.max(minPx, fontPx / Math.min(1.22, ratio));
                }

                // hard clamp with ellipsis
                ctx.font = fontPx.toFixed(3) + 'px Helvetica, Arial, sans-serif';
                var t = text;
                if (ctx.measureText(t).width > boxW) {
                    while (t.length > 1 && ctx.measureText(t + '…').width > boxW) t = t.slice(0, -1);
                    t = t.trim() + '…';
                }
                return { fontPx: fontPx, text: t, heightPx: fontPx * 1.15 };
            }

            async function buildPDF_RASTER(blocks, opts) {
                opts = Object.assign({}, DEFAULTS, opts || {});
                var recenter = (opts.recenter === 'min') ? 'min' : 'none';
                var padCfg = Number(opts.labelPadMM != null ? opts.labelPadMM : 200);
                var tolMm = Number(opts.tolMM != null ? opts.tolMM : 1.0);
                if (!isFinite(tolMm) || tolMm <= 0) tolMm = 1.0;
                var marginMm = Number(opts.marginMm != null ? opts.marginMm : 10);
                var dpi = Number(opts.pdfDpi != null ? opts.pdfDpi : 240);
                var jpegQ = (typeof opts.jpegQuality === 'number') ? opts.jpegQuality : 0.92;

                var map = opts.swf_map || window.swf_map;
                var bg = (opts.includeBackground !== false) ? getBaseImageFromSwfMap(map) : null;

                // recenter shift
                var minxShift = 0, minyShift = 0;
                if (recenter === 'min') {
                    minxShift = Infinity;
                    minyShift = Infinity;
                    for (var bi = 0; bi < blocks.length; bi++) {
                        var arr = (blocks[bi] && blocks[bi].json && blocks[bi].json.features) ? blocks[bi].json.features : [];
                        for (var fi = 0; fi < arr.length; fi++) {
                            var f = arr[fi];
                            if (!f || !f.geometry) continue;
                            var rs = _rings(f.geometry);
                            for (var rsi = 0; rsi < rs.length; rsi++) {
                                var ring = rs[rsi];
                                for (var pi = 0; pi < ring.length; pi++) {
                                    var x = Number(ring[pi][0]);
                                    var y = Number(ring[pi][1]);
                                    if (x < minxShift) minxShift = x;
                                    if (y < minyShift) minyShift = y;
                                }
                            }
                        }
                    }
                    if (!isFinite(minxShift)) { minxShift = 0; minyShift = 0; }
                }

                var feats = [];
                var booths = [];
                var allPolys = [];
                var polyCounter = 0;

                var gminx = Infinity, gminy = Infinity, gmaxx = -Infinity, gmaxy = -Infinity;

                function updateGlobal(xmm, ymm) {
                    if (xmm < gminx) gminx = xmm;
                    if (ymm < gminy) gminy = ymm;
                    if (xmm > gmaxx) gmaxx = xmm;
                    if (ymm > gmaxy) gmaxy = ymm;
                }

                // include background bbox
                if (bg && bg.url && _isNum(bg.x) && _isNum(bg.y) && _isNum(bg.w) && _isNum(bg.h)) {
                    var bgMinXmm = (bg.x - minxShift) * 1000;
                    var bgMaxXmm = (bg.x + bg.w - minxShift) * 1000;
                    var bgMaxYmm = (bg.y - minyShift) * 1000;
                    var bgMinYmm = (bg.y - bg.h - minyShift) * 1000;
                    updateGlobal(bgMinXmm, bgMinYmm); updateGlobal(bgMinXmm, bgMaxYmm);
                    updateGlobal(bgMaxXmm, bgMinYmm); updateGlobal(bgMaxXmm, bgMaxYmm);
                }

                for (var bi2 = 0; bi2 < blocks.length; bi2++) {
                    var blk = blocks[bi2];
                    var settings = blk && blk.settings ? blk.settings : {};
                    var arr2 = (blk && blk.json && blk.json.features) ? blk.json.features : [];
                    for (var fi2 = 0; fi2 < arr2.length; fi2++) {
                        var f2 = arr2[fi2];
                        if (!f2 || !f2.geometry) continue;

                        var props = f2.properties || {};
                        var fo = Object.assign({}, (settings.feature_options) || {}, (props.feature_options) || {}, (props.feature_options_override) || {});
                        var colO = _hex2rgb(fo.color) || [0, 0, 0];
                        var colF = _hex2rgb(fo.fillColor) || colO;
                        var colT = _hex2rgb(fo.label_color) || colO;

                        var strokeA = (typeof fo.opacity === 'number') ? fo.opacity : parseFloat(fo.opacity);
                        var fillA = (typeof fo.fillOpacity === 'number') ? fo.fillOpacity : parseFloat(fo.fillOpacity);
                        if (!isFinite(strokeA)) strokeA = 1;
                        if (!isFinite(fillA)) fillA = 1;

                        var rs2 = _rings(f2.geometry);
                        if (!rs2.length) continue;

                        var ringsMM = [];
                        var xmin = Infinity, ymin = Infinity, xmax = -Infinity, ymax = -Infinity;

                        for (var rsi2 = 0; rsi2 < rs2.length; rsi2++) {
                            var ring2 = rs2[rsi2];
                            var pts = [];
                            for (var pi3 = 0; pi3 < ring2.length; pi3++) {
                                var pt = ring2[pi3];
                                if (!Array.isArray(pt) || pt.length < 2) continue;
                                var xmm = (Number(pt[0]) - minxShift) * 1000;
                                var ymm = (Number(pt[1]) - minyShift) * 1000;
                                pts.push([xmm, ymm]);
                                if (xmm < xmin) xmin = xmm; if (ymm < ymin) ymin = ymm;
                                if (xmm > xmax) xmax = xmm; if (ymm > ymax) ymax = ymm;
                                updateGlobal(xmm, ymm);
                            }
                            if (pts.length >= 3) ringsMM.push(pts);
                        }
                        if (!ringsMM.length) continue;

                        var polyIdx = polyCounter++;
                        var centroid = _polyCentroid(ringsMM[0]);
                        allPolys.push({ polyIdx: polyIdx, ringsMM: ringsMM, centroid: centroid });

                        feats.push({ rings: ringsMM, colO: colO, colF: colF, strokeA: strokeA, fillA: fillA });

                        var dxW = xmax - xmin, dyH = ymax - ymin;
                        if (!(dxW > 0 && dyH > 0)) continue;

                        var padLocal = Math.min(padCfg, dxW * 0.25, dyH * 0.25);
                        var ixmin = xmin + padLocal, ixmax = xmax - padLocal, iymin = ymin + padLocal, iymax = ymax - padLocal;
                        if (ixmax <= ixmin || iymax <= iymin) continue;

                        var wM = _isNum(props.width) ? Number(props.width) : (dxW / 1000);
                        var hM = _isNum(props.height) ? Number(props.height) : (dyH / 1000);
                        var sM = _isNum(props.surface) ? Number(props.surface) : (_isNum(props.area) ? Number(props.area) : (wM * hM));
                        var name = props.name ? String(props.name) : '';
                        var cust = props.customer_name ? String(props.customer_name) : '';
                        var surfaceText = _fmt(sM) + ' m2';

                        booths.push({
                            polyIdx: polyIdx,
                            ixmin: ixmin, ixmax: ixmax, iymin: iymin, iymax: iymax,
                            colT: colT,
                            name: name, customer: cust, surfaceText: surfaceText
                        });
                    }
                }

                var openEdgeLabels = _collectOpenEdgeLabels(allPolys, tolMm, padCfg);

                if (!isFinite(gminx) || !isFinite(gminy) || !isFinite(gmaxx) || !isFinite(gmaxy) || gminx === gmaxx || gminy === gmaxy) {
                    throw new Error('invalid geometry bbox');
                }

                var widthMm = gmaxx - gminx;
                var heightMm = gmaxy - gminy;

                var landscape = widthMm >= heightMm;
                var pageWmm = landscape ? 420 : 297;
                var pageHmm = landscape ? 297 : 420;

                var availW = Math.max(1, pageWmm - 2 * marginMm);
                var availH = Math.max(1, pageHmm - 2 * marginMm);
                var scale = Math.min(availW / widthMm, availH / heightMm);
                var offsetXmm = marginMm + (availW - widthMm * scale) / 2;
                var offsetYmm = marginMm + (availH - heightMm * scale) / 2;

                var ppmm = dpi / 25.4;

                function mapPx(xmm, ymm) {
                    var xPageMm = offsetXmm + (xmm - gminx) * scale;
                    var yPageMm = offsetYmm + (gmaxy - ymm) * scale;
                    return [xPageMm * ppmm, yPageMm * ppmm];
                }

                // create canvas
                var canvas = document.createElement('canvas');
                canvas.width = Math.max(1, Math.round(pageWmm * ppmm));
                canvas.height = Math.max(1, Math.round(pageHmm * ppmm));
                var ctx = canvas.getContext('2d');

                // background white
                ctx.save();
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.restore();

                // draw background image (optional)
                if (bg && bg.url && _isNum(bg.x) && _isNum(bg.y) && _isNum(bg.w) && _isNum(bg.h)) {
                    try {
                        var im = await _loadImage(bg.url);
                        var bgMinXmm2 = (bg.x - minxShift) * 1000;
                        var bgMaxXmm2 = (bg.x + bg.w - minxShift) * 1000;
                        var bgMaxYmm2 = (bg.y - minyShift) * 1000;
                        var bgMinYmm2 = (bg.y - bg.h - minyShift) * 1000;
                        var p1 = mapPx(bgMinXmm2, bgMaxYmm2);
                        var p2 = mapPx(bgMaxXmm2, bgMinYmm2);
                        var x0 = Math.min(p1[0], p2[0]);
                        var y0 = Math.min(p1[1], p2[1]);
                        var w0 = Math.abs(p2[0] - p1[0]);
                        var h0 = Math.abs(p2[1] - p1[1]);
                        ctx.drawImage(im, x0, y0, w0, h0);
                    } catch (e) {
                        console.warn('[floorplan-export] base image skipped:', e);
                    }
                }

                // draw geometry
                ctx.lineJoin = 'miter';
                ctx.lineCap = 'butt';
                ctx.miterLimit = 4;

                for (var gi = 0; gi < feats.length; gi++) {
                    var featG = feats[gi];
                    for (var ri3 = 0; ri3 < featG.rings.length; ri3++) {
                        var ringG = featG.rings[ri3];
                        if (ringG.length < 3) continue;

                        ctx.beginPath();
                        var p0 = mapPx(ringG[0][0], ringG[0][1]);
                        ctx.moveTo(p0[0], p0[1]);
                        for (var pi4 = 1; pi4 < ringG.length; pi4++) {
                            var pN = mapPx(ringG[pi4][0], ringG[pi4][1]);
                            ctx.lineTo(pN[0], pN[1]);
                        }
                        ctx.closePath();

                        ctx.fillStyle = _rgba(featG.colF, featG.fillA);
                        ctx.strokeStyle = _rgba(featG.colO, featG.strokeA);
                        ctx.lineWidth = 1; // hairline-ish at chosen DPI
                        ctx.fill();
                        ctx.stroke();
                    }
                }

                // model-space text sizes (match DXF, scale to page)
                var baseNamePx = Math.max(1, 300 * scale * ppmm);
                var baseCustPx = Math.max(1, 250 * scale * ppmm);
                var baseSurfPx = Math.max(1, 250 * scale * ppmm);
                var baseEdgePx = Math.max(1, 220 * scale * ppmm);

                var minPxBox = 0.8 * (dpi / 72);
                var minPxSingle = 0.45 * (dpi / 72);

                // draw labels + open-edge lengths
                for (var bi3 = 0; bi3 < booths.length; bi3++) {
                    var b = booths[bi3];
                    var ixmin2 = b.ixmin, ixmax2 = b.ixmax, iymin2 = b.iymin, iymax2 = b.iymax;

                    var leftX = mapPx(ixmin2, (iymin2 + iymax2) / 2)[0];
                    var rightX = mapPx(ixmax2, (iymin2 + iymax2) / 2)[0];
                    var centerX = (leftX + rightX) / 2;

                    var topY = mapPx(ixmin2, iymax2)[1];
                    var bottomY = mapPx(ixmin2, iymin2)[1];

                    var iwPageMm = (ixmax2 - ixmin2) * scale;
                    var ihPageMm = (iymax2 - iymin2) * scale;
                    if (!(iwPageMm > 0 && ihPageMm > 0)) continue;

                    var iwPagePx = iwPageMm * ppmm;
                    var ihPagePx = ihPageMm * ppmm;
                    if (!(iwPagePx > 2 && ihPagePx > 2)) continue;

                    // label areas in MM (then to px)
                    var nameBoxH_mm = _clamp(iwPageMm * 0.32, 3.0, 18.0);
                    var surfBoxH_mm = _clamp(iwPageMm * 0.26, 2.5, 14.0);
                    var sumH_mm = nameBoxH_mm + surfBoxH_mm;
                    if (sumH_mm > ihPageMm) {
                        var fmm = ihPageMm / sumH_mm;
                        nameBoxH_mm *= fmm;
                        surfBoxH_mm *= fmm;
                    }

                    var nameBoxH_px = nameBoxH_mm * ppmm;
                    var surfBoxH_px = surfBoxH_mm * ppmm;

                    var nameTop = topY;
                    var nameBottom = topY + nameBoxH_px;

                    var surfBottom = bottomY;
                    var surfTop = bottomY - surfBoxH_px;

                    var custTop = nameBottom;
                    var custBottom = surfTop;
                    var custBoxH_px = Math.max(0, custBottom - custTop);

                    ctx.fillStyle = _rgba(b.colT, 1);
                    ctx.textBaseline = 'top';

                    if (b.name) {
                        ctx.textAlign = 'left';
                        var boxN = _fitTextBox(ctx, b.name, Math.max(2, Math.abs(rightX - leftX)), Math.max(2, nameBoxH_px), baseNamePx, minPxBox, 3);
                        ctx.font = boxN.fontPx.toFixed(3) + 'px Helvetica, Arial, sans-serif';
                        for (var li = 0; li < boxN.lines.length; li++) {
                            ctx.fillText(boxN.lines[li], leftX, nameTop + li * boxN.lineH);
                        }
                    }

                    if (b.customer && custBoxH_px > 2) {
                        ctx.textAlign = 'center';
                        var boxC = _fitTextBox(ctx, b.customer, Math.max(2, Math.abs(rightX - leftX)), Math.max(2, custBoxH_px), baseCustPx, minPxBox, 4);
                        ctx.font = boxC.fontPx.toFixed(3) + 'px Helvetica, Arial, sans-serif';
                        var yStart = custTop + Math.max(0, (custBoxH_px - boxC.heightPx) / 2);
                        for (var li2 = 0; li2 < boxC.lines.length; li2++) {
                            ctx.fillText(boxC.lines[li2], centerX, yStart + li2 * boxC.lineH);
                        }
                    }

                    if (b.surfaceText) {
                        ctx.textAlign = 'right';
                        var boxS = _fitSingleLine(ctx, b.surfaceText, Math.max(2, Math.abs(rightX - leftX)), Math.max(2, surfBoxH_px), baseSurfPx, minPxSingle);
                        ctx.font = boxS.fontPx.toFixed(3) + 'px Helvetica, Arial, sans-serif';
                        var ySurf = surfBottom - boxS.heightPx;
                        ctx.fillText(boxS.text, rightX, ySurf);
                    }

                    // open-edge lengths
                    var labs = openEdgeLabels.get(b.polyIdx);
                    if (labs && labs.length) {
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';
                        var edgePx = Math.max(minPxSingle, baseEdgePx);
                        ctx.font = edgePx.toFixed(3) + 'px Helvetica, Arial, sans-serif';
                        for (var el = 0; el < labs.length; el++) {
                            var lab = labs[el];
                            var pLab = mapPx(lab.xmm, lab.ymm);
                            ctx.fillText(lab.text, pLab[0], pLab[1]);
                        }
                    }
                }

                // convert to JPEG bytes (if tainted due to background, retry without bg)
                var jpegBytes;
                try {
                    jpegBytes = await _canvasToJpegBytes(canvas, jpegQ);
                } catch (e1) {
                    console.warn('[floorplan-export] PDF render failed (maybe CORS). Retrying without background.', e1);
                    if (bg) {
                        // retry without background
                        var opts2 = Object.assign({}, opts, { includeBackground: false });
                        return buildPDF_RASTER(blocks, opts2);
                    }
                    throw e1;
                }

                return _buildPdfFromJpeg(jpegBytes, pageWmm, pageHmm, canvas.width, canvas.height);
            }

            /* =====================================================================
               PDF builder (vector via jsPDF) + raster fallback
               - Vector PDF => selectable text + vector booths (matches userscript output)
               - Raster PDF => legacy fallback (single image)
               ===================================================================== */

            var __toddoo_jsPDF_loader_promise = null;

            function _getJsPDFNS() {
                try {
                    if (window.jspdf && window.jspdf.jsPDF) return window.jspdf;
                    if (window.jsPDF) return { jsPDF: window.jsPDF };
                } catch (_) { }
                return null;
            }

            function _loadScriptOnce(url, id) {
                if (__toddoo_jsPDF_loader_promise) return __toddoo_jsPDF_loader_promise;
                __toddoo_jsPDF_loader_promise = new Promise(function (resolve) {
                    try {
                        var existing = id ? document.getElementById(id) : null;
                        if (existing) { resolve(true); return; }
                        var s = document.createElement('script');
                        if (id) s.id = id;
                        s.async = true;
                        s.src = String(url);
                        s.onload = function () { resolve(true); };
                        s.onerror = function () { resolve(false); };
                        (document.head || document.documentElement).appendChild(s);
                    } catch (_) { resolve(false); }
                });
                return __toddoo_jsPDF_loader_promise;
            }

            async function _ensureJsPDF(opts) {
                var ns = _getJsPDFNS();
                if (ns && ns.jsPDF) return ns;

                var url = (opts && opts.jspdfUrl) ? opts.jspdfUrl
                    : (DEFAULTS && DEFAULTS.jspdfUrl) ? DEFAULTS.jspdfUrl
                    : null;

                if (!url) return null;

                try { await _loadScriptOnce(url, 'toddoo_jspdf_umd'); } catch (_) { }
                ns = _getJsPDFNS();
                return (ns && ns.jsPDF) ? ns : null;
            }

            function _blobToDataURL(blob) {
                return new Promise(function (resolve, reject) {
                    try {
                        var r = new FileReader();
                        r.onload = function () { resolve(String(r.result)); };
                        r.onerror = function () { reject(new Error('FileReader failed')); };
                        r.readAsDataURL(blob);
                    } catch (e) { reject(e); }
                });
            }

            async function _fetchAsDataURL(url) {
                if (!url) return null;
                if (/^data:image\//i.test(url)) return String(url);

                var res = null;
                try { res = await fetch(url, { credentials: 'omit', mode: 'cors' }); } catch (_) { res = null; }
                if (!res || !res.ok) {
                    try { res = await fetch(url, { credentials: 'include', mode: 'cors' }); } catch (_) { res = null; }
                }
                if (!res || !res.ok) return null;

                var blob = null;
                try { blob = await res.blob(); } catch (_) { blob = null; }
                if (!blob || !blob.size) return null;

                return await _blobToDataURL(blob);
            }

            function _dataFmt(dataUrl) {
                var m = String(dataUrl || '').match(/^data:image\/(png|jpeg|jpg)/i);
                var f = (m && m[1]) ? String(m[1]).toLowerCase() : '';
                if (f === 'jpeg' || f === 'jpg') return 'JPEG';
                if (f === 'png') return 'PNG';
                return 'UNKNOWN';
            }

            async function _resolveImageForJsPDF(url, opts, cache) {
                try {
                    if (!url) return null;

                    var key0 = 'orig:' + url;
                    if (cache && cache.has(key0)) return cache.get(key0);

                    var dataUrl = await _fetchAsDataURL(url);
                    if (!dataUrl) return null;

                    var fmt0 = _dataFmt(dataUrl);

                    // load into Image to get dimensions
                    var img = await new Promise(function (resolve, reject) {
                        try {
                            var im = new Image();
                            im.onload = function () { resolve(im); };
                            im.onerror = function () { reject(new Error('image decode failed')); };
                            im.src = dataUrl;
                        } catch (e) { reject(e); }
                    });

                    var w = img.naturalWidth || img.width || 0;
                    var h = img.naturalHeight || img.height || 0;
                    if (!w || !h) return null;

                    var maxPx = Number(opts && opts.bgMaxPx != null ? opts.bgMaxPx : 9000);
                    if (!isFinite(maxPx) || maxPx <= 0) maxPx = 9000;

                    var force = (opts && opts.bgForceReencode === true);
                    var q = (typeof (opts && opts.jpegQuality) === 'number') ? opts.jpegQuality : 0.92;
                    if (!isFinite(q) || q <= 0 || q > 1) q = 0.92;

                    var maxSide = Math.max(w, h);
                    var s = (maxSide > maxPx) ? (maxPx / maxSide) : 1;

                    // if already JPEG and no downscale and not forcing: keep original
                    if (fmt0 === 'JPEG' && s >= 0.999 && !force) {
                        var out0 = { data: dataUrl, fmt: 'JPEG' };
                        if (cache) cache.set(key0, out0);
                        return out0;
                    }

                    var cw = Math.max(1, Math.round(w * s));
                    var ch = Math.max(1, Math.round(h * s));

                    var key1 = 'jpeg:' + url + ':' + cw + 'x' + ch + ':q' + q;
                    if (cache && cache.has(key1)) return cache.get(key1);

                    var c = document.createElement('canvas');
                    c.width = cw; c.height = ch;
                    var ctx = c.getContext('2d');

                    // white background (avoid transparency issues)
                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, cw, ch);
                    try { ctx.imageSmoothingEnabled = true; } catch (_) { }
                    try { ctx.imageSmoothingQuality = 'high'; } catch (_) { }
                    ctx.drawImage(img, 0, 0, cw, ch);

                    var jpeg = c.toDataURL('image/jpeg', q);
                    var out = { data: jpeg, fmt: 'JPEG' };
                    if (cache) cache.set(key1, out);
                    return out;
                } catch (e) {
                    console.warn('[floorplan-export] resolveImageForJsPDF failed:', e);
                    return null;
                }
            }

            async function buildPDF_VECTOR(blocks, opts, jsPDFCtor) {
                opts = Object.assign({}, DEFAULTS, opts || {});
                var recenter = (opts.recenter === 'min') ? 'min' : 'none';
                var padCfg = Number(opts.labelPadMM != null ? opts.labelPadMM : 200);
                var tolMm = Number(opts.tolMM != null ? opts.tolMM : 1.0);
                if (!isFinite(tolMm) || tolMm <= 0) tolMm = 1.0;
                var marginMm = Number(opts.marginMm != null ? opts.marginMm : 10);

                var map = opts.swf_map || window.swf_map;
                var bg = (opts.includeBackground !== false) ? getBaseImageFromSwfMap(map) : null;

                var jspdfNS = await _ensureJsPDF(opts);
                var jsPDF = jsPDFCtor || (jspdfNS && jspdfNS.jsPDF ? jspdfNS.jsPDF : null);
                if (!jsPDF) throw new Error('jsPDF not available');

                // recenter shift
                var minxShift = 0, minyShift = 0;
                if (recenter === 'min') {
                    minxShift = Infinity;
                    minyShift = Infinity;
                    for (var bi = 0; bi < blocks.length; bi++) {
                        var arr = (blocks[bi] && blocks[bi].json && blocks[bi].json.features) ? blocks[bi].json.features : [];
                        for (var fi = 0; fi < arr.length; fi++) {
                            var f = arr[fi];
                            if (!f || !f.geometry) continue;
                            var rs = _rings(f.geometry);
                            for (var rsi = 0; rsi < rs.length; rsi++) {
                                var ring = rs[rsi];
                                for (var pi = 0; pi < ring.length; pi++) {
                                    var x = Number(ring[pi][0]);
                                    var y = Number(ring[pi][1]);
                                    if (x < minxShift) minxShift = x;
                                    if (y < minyShift) minyShift = y;
                                }
                            }
                        }
                    }
                    if (!isFinite(minxShift)) { minxShift = 0; minyShift = 0; }
                }

                var feats = [];
                var booths = [];
                var allPolys = [];
                var polyCounter = 0;

                var gminx = Infinity, gminy = Infinity, gmaxx = -Infinity, gmaxy = -Infinity;

                function updateGlobal(xmm, ymm) {
                    if (xmm < gminx) gminx = xmm;
                    if (ymm < gminy) gminy = ymm;
                    if (xmm > gmaxx) gmaxx = xmm;
                    if (ymm > gmaxy) gmaxy = ymm;
                }

                // include background bbox
                if (bg && bg.url && _isNum(bg.x) && _isNum(bg.y) && _isNum(bg.w) && _isNum(bg.h)) {
                    var bgMinXmm = (bg.x - minxShift) * 1000;
                    var bgMaxXmm = (bg.x + bg.w - minxShift) * 1000;
                    var bgMaxYmm = (bg.y - minyShift) * 1000;
                    var bgMinYmm = (bg.y - bg.h - minyShift) * 1000;
                    updateGlobal(bgMinXmm, bgMinYmm); updateGlobal(bgMinXmm, bgMaxYmm);
                    updateGlobal(bgMaxXmm, bgMinYmm); updateGlobal(bgMaxXmm, bgMaxYmm);
                }

                for (var bi2 = 0; bi2 < blocks.length; bi2++) {
                    var blk = blocks[bi2];
                    var settings = blk && blk.settings ? blk.settings : {};
                    var arr2 = (blk && blk.json && blk.json.features) ? blk.json.features : [];
                    for (var fi2 = 0; fi2 < arr2.length; fi2++) {
                        var f2 = arr2[fi2];
                        if (!f2 || !f2.geometry) continue;

                        var props = f2.properties || {};
                        var fo = Object.assign({}, (settings.feature_options) || {}, (props.feature_options) || {}, (props.feature_options_override) || {});
                        var colO = _hex2rgb(fo.color) || [0, 0, 0];
                        var colF = _hex2rgb(fo.fillColor) || colO;
                        var colT = _hex2rgb(fo.label_color) || colO;

                        var rs2 = _rings(f2.geometry);
                        if (!rs2.length) continue;

                        var ringsMM = [];
                        var xmin = Infinity, ymin = Infinity, xmax = -Infinity, ymax = -Infinity;

                        for (var rsi2 = 0; rsi2 < rs2.length; rsi2++) {
                            var ring2 = rs2[rsi2];
                            var pts = [];
                            for (var pi3 = 0; pi3 < ring2.length; pi3++) {
                                var pt = ring2[pi3];
                                if (!Array.isArray(pt) || pt.length < 2) continue;
                                var xmm = (Number(pt[0]) - minxShift) * 1000;
                                var ymm = (Number(pt[1]) - minyShift) * 1000;
                                pts.push([xmm, ymm]);
                                if (xmm < xmin) xmin = xmm; if (ymm < ymin) ymin = ymm;
                                if (xmm > xmax) xmax = xmm; if (ymm > ymax) ymax = ymm;
                                updateGlobal(xmm, ymm);
                            }
                            if (pts.length >= 3) ringsMM.push(pts);
                        }
                        if (!ringsMM.length) continue;

                        var polyIdx = polyCounter++;
                        var centroid = _polyCentroid(ringsMM[0]);
                        allPolys.push({ polyIdx: polyIdx, ringsMM: ringsMM, centroid: centroid });

                        feats.push({ rings: ringsMM, colO: colO, colF: colF });

                        var dxW = xmax - xmin, dyH = ymax - ymin;
                        if (!(dxW > 0 && dyH > 0)) continue;

                        var padLocal = Math.min(padCfg, dxW * 0.25, dyH * 0.25);
                        var ixmin = xmin + padLocal, ixmax = xmax - padLocal, iymin = ymin + padLocal, iymax = ymax - padLocal;
                        if (ixmax <= ixmin || iymax <= iymin) continue;

                        var wM = _isNum(props.width) ? Number(props.width) : (dxW / 1000);
                        var hM = _isNum(props.height) ? Number(props.height) : (dyH / 1000);
                        var sM = _isNum(props.surface) ? Number(props.surface) : (_isNum(props.area) ? Number(props.area) : (wM * hM));
                        var name = props.name ? String(props.name) : '';
                        var cust = props.customer_name ? String(props.customer_name) : '';
                        var surfaceText = _fmt(sM) + ' m2';

                        booths.push({
                            polyIdx: polyIdx,
                            ixmin: ixmin, ixmax: ixmax, iymin: iymin, iymax: iymax,
                            bboxWmm: dxW, bboxHmm: dyH,
                            colT: colT,
                            name: name, customer: cust, surfaceText: surfaceText
                        });
                    }
                }

                var openEdgeLabels = _collectOpenEdgeLabels(allPolys, tolMm, padCfg);

                if (!isFinite(gminx) || !isFinite(gminy) || !isFinite(gmaxx) || !isFinite(gmaxy) || gminx === gmaxx || gminy === gmaxy) {
                    throw new Error('invalid geometry bbox');
                }

                var widthMm = gmaxx - gminx;
                var heightMm = gmaxy - gminy;

                var orientation = (widthMm >= heightMm) ? 'landscape' : 'portrait';
                var doc = new jsPDF({ orientation: orientation, unit: 'mm', format: 'a3', compress: true });

                var pageW = doc.internal.pageSize.getWidth();
                var pageH = doc.internal.pageSize.getHeight();
                var availW = Math.max(1, pageW - 2 * marginMm);
                var availH = Math.max(1, pageH - 2 * marginMm);
                var scale = Math.min(availW / widthMm, availH / heightMm);
                var offsetX = marginMm + (availW - widthMm * scale) / 2;
                var offsetY = marginMm + (availH - heightMm * scale) / 2;

                function mapPt(xmm, ymm) {
                    return [
                        offsetX + (xmm - gminx) * scale,
                        offsetY + (gmaxy - ymm) * scale
                    ];
                }

                // background
                if (bg && bg.url && _isNum(bg.x) && _isNum(bg.y) && _isNum(bg.w) && _isNum(bg.h)) {
                    try {
                        var cache = new Map();
                        var attempts = (opts && Array.isArray(opts.bgAttempts)) ? opts.bgAttempts : null;
                        if (!attempts) {
                            attempts = [
                                { bgMaxPx: (opts && opts.bgMaxPx != null ? opts.bgMaxPx : 9000), jpegQuality: (typeof (opts && opts.jpegQuality) === 'number' ? opts.jpegQuality : 0.92), bgForceReencode: (opts && opts.bgForceReencode === true) },
                                { bgMaxPx: 9000, jpegQuality: 0.88, bgForceReencode: true },
                                { bgMaxPx: 7000, jpegQuality: 0.82, bgForceReencode: true },
                                { bgMaxPx: 5200, jpegQuality: 0.76, bgForceReencode: true },
                                { bgMaxPx: 3800, jpegQuality: 0.70, bgForceReencode: true },
                                { bgMaxPx: 2600, jpegQuality: 0.62, bgForceReencode: true }
                            ];
                        }

                        var resolved = null;
                        for (var ai = 0; ai < attempts.length; ai++) {
                            var a = attempts[ai] || {};
                            var trial = Object.assign({}, opts, {
                                bgMaxPx: a.bgMaxPx,
                                jpegQuality: a.jpegQuality,
                                bgForceReencode: a.bgForceReencode
                            });
                            resolved = await _resolveImageForJsPDF(bg.url, trial, cache);
                            if (resolved && resolved.data) break;
                        }
                        if (resolved && resolved.data) {
                            var bgMinXmm2 = (bg.x - minxShift) * 1000;
                            var bgMaxXmm2 = (bg.x + bg.w - minxShift) * 1000;
                            var bgMaxYmm2 = (bg.y - minyShift) * 1000;
                            var bgMinYmm2 = (bg.y - bg.h - minyShift) * 1000;
                            var p1 = mapPt(bgMinXmm2, bgMaxYmm2);
                            var p2 = mapPt(bgMaxXmm2, bgMinYmm2);
                            doc.addImage(resolved.data, 'JPEG', p1[0], p1[1], (p2[0] - p1[0]), (p2[1] - p1[1]));
                        }
                    } catch (eBg) {
                        console.warn('[floorplan-export] background addImage failed:', eBg);
                    }
                }

                // geometry (hairline)
                for (var gi = 0; gi < feats.length; gi++) {
                    var featG = feats[gi];
                    var rO = featG.colO[0], gO = featG.colO[1], bO = featG.colO[2];
                    var rF = featG.colF[0], gF = featG.colF[1], bF = featG.colF[2];

                    for (var ri = 0; ri < featG.rings.length; ri++) {
                        var ring = featG.rings[ri];
                        if (ring.length < 3) continue;

                        var ptsPdf = [];
                        for (var pi4 = 0; pi4 < ring.length; pi4++) {
                            var pt4 = ring[pi4];
                            var mp = mapPt(pt4[0], pt4[1]);
                            ptsPdf.push(mp);
                        }
                        if (ptsPdf.length < 3) continue;

                        doc.setDrawColor(rO, gO, bO);
                        doc.setFillColor(rF, gF, bF);
                        doc.setLineWidth(0);

                        if (typeof doc.lines === 'function') {
                            var segs = [];
                            var prev = ptsPdf[0];
                            for (var si = 1; si < ptsPdf.length; si++) {
                                var cur = ptsPdf[si];
                                segs.push([cur[0] - prev[0], cur[1] - prev[1]]);
                                prev = cur;
                            }
                            doc.lines(segs, ptsPdf[0][0], ptsPdf[0][1], [1, 1], 'FD', true);
                        } else {
                            // fallback: stroke only (rare)
                            for (var li = 1; li < ptsPdf.length; li++) {
                                doc.line(ptsPdf[li - 1][0], ptsPdf[li - 1][1], ptsPdf[li][0], ptsPdf[li][1]);
                            }
                            doc.line(ptsPdf[ptsPdf.length - 1][0], ptsPdf[ptsPdf.length - 1][1], ptsPdf[0][0], ptsPdf[0][1]);
                        }
                    }
                }

                // text
                doc.setFont('helvetica', 'normal');

                var scaleFactor = doc.internal.scaleFactor || (72 / 25.4);
                var lineHeightFactor = (doc.internal.getLineHeightFactor && typeof doc.internal.getLineHeightFactor === 'function')
                    ? doc.internal.getLineHeightFactor()
                    : 1.15;

                function fitTextBoxStrict(text, boxWmm, boxHmm, basePt, minPt, maxLines) {
                    text = String(text || '').trim();
                    if (!text) text = ' ';
                    boxWmm = Math.max(0.5, Number(boxWmm) || 0.5);
                    boxHmm = Math.max(0.5, Number(boxHmm) || 0.5);

                    var hardMinPt = Math.max(0.35, Number(minPt) || 0.35);
                    var fontPt = Math.max(hardMinPt, Number(basePt) || hardMinPt);

                    function measureLines(lines, pt) {
                        doc.setFontSize(pt);
                        var maxW = 0;
                        for (var i = 0; i < lines.length; i++) maxW = Math.max(maxW, doc.getTextWidth(lines[i]));
                        var hMm = (pt * lineHeightFactor * lines.length) / scaleFactor;
                        return { wMm: maxW, hMm: hMm };
                    }

                    var words = text.split(/\s+/).filter(Boolean);
                    if (!words.length) words = [' '];

                    for (var tries = 0; tries < 140; tries++) {
                        var lines = [];
                        var line = words[0];
                        doc.setFontSize(fontPt);
                        for (var w = 1; w < words.length; w++) {
                            var test = line + ' ' + words[w];
                            if (doc.getTextWidth(test) <= boxWmm) {
                                line = test;
                            } else {
                                lines.push(line);
                                line = words[w];
                                if (maxLines && lines.length >= maxLines) break;
                            }
                        }
                        if (line && (!maxLines || lines.length < maxLines)) lines.push(line);

                        // if too many lines, shrink
                        if (maxLines && lines.length > maxLines) lines = lines.slice(0, maxLines);

                        var m = measureLines(lines, fontPt);
                        if (m.wMm <= boxWmm && m.hMm <= boxHmm) {
                            return { fontPt: fontPt, lines: lines, heightMm: m.hMm };
                        }

                        var ratioW = m.wMm > boxWmm ? (m.wMm / boxWmm) : 1;
                        var ratioH = m.hMm > boxHmm ? (m.hMm / boxHmm) : 1;
                        var ratio = Math.max(ratioW, ratioH);

                        if (fontPt <= hardMinPt) break;
                        fontPt = Math.max(hardMinPt, fontPt / Math.min(1.22, ratio));
                    }

                    // fallback: single line trimmed
                    doc.setFontSize(fontPt);
                    var t = text;
                    while (t.length > 1 && doc.getTextWidth(t) > boxWmm) t = t.slice(0, -1);
                    var hMm2 = (fontPt * lineHeightFactor) / scaleFactor;
                    return { fontPt: fontPt, lines: [t], heightMm: hMm2 };
                }

                function fitSingleLineText(text, boxWmm, boxHmm, basePt, minPt) {
                    text = String(text || '').replace(/\s+/g, ' ').trim();
                    if (!text) text = ' ';
                    boxWmm = Math.max(0.5, Number(boxWmm) || 0.5);
                    boxHmm = Math.max(0.5, Number(boxHmm) || 0.5);

                    var hardMinPt = Math.max(0.35, Number(minPt) || 0.35);
                    var fontPt = Math.max(hardMinPt, Number(basePt) || hardMinPt);

                    for (var tries = 0; tries < 140; tries++) {
                        doc.setFontSize(fontPt);
                        var wMm = doc.getTextWidth(text);
                        var hMm = (fontPt * lineHeightFactor) / scaleFactor;

                        if (wMm <= boxWmm && hMm <= boxHmm) return { fontPt: fontPt, text: text, heightMm: hMm };

                        var ratioW = wMm > boxWmm ? (wMm / boxWmm) : 1;
                        var ratioH = hMm > boxHmm ? (hMm / boxHmm) : 1;
                        var ratio = Math.max(ratioW, ratioH);

                        if (fontPt <= hardMinPt) break;
                        fontPt = Math.max(hardMinPt, fontPt / Math.min(1.22, ratio));
                    }

                    doc.setFontSize(fontPt);
                    var wMm2 = doc.getTextWidth(text);
                    if (wMm2 > boxWmm) {
                        var shrink = Math.max(0.25, fontPt * (boxWmm / Math.max(0.0001, wMm2)));
                        doc.setFontSize(shrink);
                        var hMm2 = (shrink * lineHeightFactor) / scaleFactor;
                        return { fontPt: shrink, text: text, heightMm: hMm2 };
                    }
                    var hMm3 = (fontPt * lineHeightFactor) / scaleFactor;
                    return { fontPt: fontPt, text: text, heightMm: hMm3 };
                }

                // model-space text sizes (match DXF, scale to page)
                var PT_PER_MM = 72 / 25.4;
                function modelMmToPt(mm) {
                    var mmn = Number(mm) || 0;
                    return Math.max(0.5, (mmn * scale) * PT_PER_MM);
                }
                var PT_NAME = modelMmToPt(300);
                var PT_CUSTOM = modelMmToPt(250);
                var PT_SURFACE = modelMmToPt(250);
                var PT_EDGE = modelMmToPt(220);

                for (var bi3 = 0; bi3 < booths.length; bi3++) {
                    var b = booths[bi3];

                    var ixmin = b.ixmin, ixmax = b.ixmax, iymin = b.iymin, iymax = b.iymax;
                    var iwGeom = ixmax - ixmin;
                    var ihGeom = iymax - iymin;
                    if (!(iwGeom > 0 && ihGeom > 0)) continue;

                    var iwPage = iwGeom * scale;
                    var ihPage = ihGeom * scale;
                    if (!(iwPage > 0 && ihPage > 0)) continue;

                    var leftX = mapPt(ixmin, (iymin + iymax) / 2)[0];
                    var rightX = mapPt(ixmax, (iymin + iymax) / 2)[0];
                    var centerX = (leftX + rightX) / 2;

                    var topY = mapPt(ixmin, iymax)[1];
                    var bottomY = mapPt(ixmin, iymin)[1];

                    // label areas (based on width, capped)
                    var nameBoxH = _clamp(iwPage * 0.32, 3.0, 18.0);
                    var surfBoxH = _clamp(iwPage * 0.26, 2.5, 14.0);
                    var sumH = nameBoxH + surfBoxH;
                    if (sumH > ihPage) { var f = ihPage / sumH; nameBoxH *= f; surfBoxH *= f; }

                    var nameTop = topY;
                    var nameBottom = topY + nameBoxH;

                    var surfBottom = bottomY;
                    var surfTop = bottomY - surfBoxH;

                    var custTop = nameBottom;
                    var custBottom = surfTop;
                    var custBoxH = Math.max(0, custBottom - custTop);

                    var rt = b.colT[0], gt = b.colT[1], bt = b.colT[2];
                    doc.setTextColor(rt, gt, bt);

                    if (b.name) {
                        var boxN = fitTextBoxStrict(b.name, iwPage, nameBoxH, PT_NAME, 0.8, 3);
                        doc.setFontSize(boxN.fontPt);
                        doc.text(boxN.lines, leftX, nameTop, { align: 'left', baseline: 'top' });
                    }

                    if (b.customer && custBoxH > 0) {
                        var boxC = fitTextBoxStrict(b.customer, iwPage, custBoxH, PT_CUSTOM, 0.8, 4);
                        var yTop = custTop + Math.max(0, (custBoxH - boxC.heightMm) / 2);
                        doc.setFontSize(boxC.fontPt);
                        doc.text(boxC.lines, centerX, yTop, { align: 'center', baseline: 'top' });
                    }

                    if (b.surfaceText) {
                        var boxS = fitSingleLineText(b.surfaceText, iwPage, surfBoxH, PT_SURFACE, 0.45);
                        var yTop2 = surfBottom - boxS.heightMm;
                        doc.setFontSize(boxS.fontPt);
                        doc.text(boxS.text, rightX, yTop2, { align: 'right', baseline: 'top' });
                    }

                    // open-edge lengths (horizontal for readability)
                    var labs = openEdgeLabels.get(b.polyIdx);
                    if (labs && labs.length) {
                        doc.setFontSize(Math.max(0.6, PT_EDGE));
                        for (var li2 = 0; li2 < labs.length; li2++) {
                            var lab = labs[li2];
                            var pLab = mapPt(lab.xmm, lab.ymm);
                            doc.text(lab.text, pLab[0], pLab[1], { align: 'center', baseline: 'middle' });
                        }
                    }
                }

                return doc.output('arraybuffer');
            }


            // buildPDF wrapper: vector (jsPDF) by default, raster fallback when needed
            async function buildPDF(blocks, opts) {
                opts = Object.assign({}, DEFAULTS, opts || {});
                var engine = (opts && opts.pdfEngine) ? String(opts.pdfEngine) : 'auto';

                if (engine === 'raster') {
                    return await buildPDF_RASTER(blocks, opts);
                }

                var ns = await _ensureJsPDF(opts);
                if (ns && ns.jsPDF) {
                    return await buildPDF_VECTOR(blocks, opts, ns.jsPDF);
                }

                if (engine === 'vector') {
                    throw new Error('Vector PDF requested but jsPDF could not be loaded. Set DEFAULTS.jspdfUrl or opts.jspdfUrl.');
                }

                // auto => fallback
                return await buildPDF_RASTER(blocks, opts);
            }

            /* =====================================================================
               Public API
               ===================================================================== */
            async function exportAll(opts) {
                opts = Object.assign({}, DEFAULTS, opts || {});
                var map = opts.swf_map || window.swf_map;

                var blocks = collectBlocksFromSwfMap(map, opts);
                if (!blocks || blocks.length === 0) throw new Error('no layers captured');

                // merged.json
                _downloadText('merged.json', JSON.stringify(blocks, null, 2), 'application/json');

                // DXF
                var dxf = buildDXF(blocks, { recenter: opts.recenter, labelPadMM: opts.labelPadMM, tolMM: opts.tolMM });
                _downloadText('floorplan.dxf', dxf, 'application/dxf');

                // PDF
                var pdfBytes = await buildPDF(blocks, opts);
                _downloadBytes('floorplan.pdf', pdfBytes, 'application/pdf');

                return true;
            }

            window.ToddooFloorplanExporter = {
                defaults: DEFAULTS,
                collectBlocksFromSwfMap: collectBlocksFromSwfMap,
                getBaseImageFromSwfMap: getBaseImageFromSwfMap,
                buildDXF: buildDXF,
                buildPDF: buildPDF,
                exportAll: exportAll
            };

            // Menu hook (Floorplan Control Panel -> Export)
            window.toddoo_floorplan_export_all = async function () {
                try {
                    var saveFn = (typeof window.server_save_all === 'function') ? window.server_save_all : null;

                    if (saveFn) {
                        _toast('Saving floorplan…');
                        await new Promise(function (resolve) {
                            try { saveFn(resolve); } catch (_) { resolve(); }
                        });
                    }

                    _toast('Exporting…');
                    await exportAll({ swf_map: window.swf_map });

                    _toast('Export complete', 'green white-text');
                } catch (e) {
                    console.error('[floorplan-export] failed', e);
                    _toast('Export failed: ' + (e && e.message ? e.message : e), 'red white-text');
                    try { alert('Export failed: ' + (e && e.message ? e.message : e)); } catch (_) { }
                }
            };
        })();


        function init_floorplan_core7(event_id,floorplan_id,callback=null){
            let params = {
                "action":"GET_FLOORPLAN_INFO",
                "event_id":event_id,
            }
            server(params,function(response_object){
                // Legacy floorplan V < 3
                source_plane = [
                    [0,0],
                    [response_object.data.floorplan_render_data.width,0],
                    [response_object.data.floorplan_render_data.width,response_object.data.floorplan_render_data.height],
                    [0,response_object.data.floorplan_render_data.height],
                ]
                target_plane = [
                    [0,response_object.data.floorplan_render_data.height],
                    [response_object.data.floorplan_render_data.width,response_object.data.floorplan_render_data.height],
                    [response_object.data.floorplan_render_data.width,0],
                    [0,0],
                ]
                let swf_floorplan_object = {
                    element:$("#floorplan_cube"),
                    source:source_plane, // Legacy floorplan V < 3
                    target:target_plane,
                    height:response_object.data.floorplan_render_data.height,
                    width:response_object.data.floorplan_render_data.width,
                    image:response_object.data.floorplan_render_data.image,
                    highlight_color:"#800080",
                    quick_draw:function(){
                        $("[layer='booth']").find('.extra_input_container').hide();
                        swf_map.draw({layer_name:'booth',type:'rectangle',continuous:true,});
                    },
                }
                swf_map = new swf_floorplan(swf_floorplan_object)
                swf_map.ready(function(){
                    ensure_floorplan_nav_controls();
                    launch_control_panel({name:swf_map.name,id:swf_map.floorplan_id,floorplans:[]})
                    load_floorplan_item_core7(floorplan_id)
                    swf_map.make_layer({
                        name:"booth",
                        accounted_for_neighbor:1,
                        public:1,
                        traversable:0,
                        influence_price:0,
                        order:2000,
                        draw_mode:["rectangle","polygon","evenpolygon","polycircle","clipcircle"],
                        style_category:{
                            "status_id;EQ0":{
                                fillColor:response_object.data.colors.color_available
                            },
                            "status_id;EQ1":{
                                fillColor:response_object.data.colors.color_in_option
                            },
                            "status_id;EQ2":{
                                fillColor:response_object.data.colors.color_sold
                            },
                        },
                        feature_options:{
                            label:1,
                            label_position:"top left",
                            label_color:"#333333",
                            label_rotation:0,
                        },
                        attributes_include_item:[
                            "reduction",
                            "surface",
                            "status_id",
                            "status",
                            "floor",
                            "ceil",
                        ],
                        delete:false,
                    })
                })
                init_admin_feature()
            })
        }
        function load_floorplan_item_core7(floorplan_id){
            let params = {
                action: 'fill_floorplan', 
                floorplan_id:floorplan_id,
                cube_width:$("#floorplan1").outerWidth(), 
                cube_height:$("#floorplan1").outerHeight(),
                event_id:"<?= $event_id ?>",
            };
            server(params,function(response_object){
                function add_items_v7(response_object){
                    let data = response_object
                    let booths = response_object.booths
                    let floorplan_items = response_object.floorplan_items
                    let factor = response_object.cube_width/response_object.floorplan_width
                    let booth_ready = []
                    $.each(booths,function(index,value){
                        value["factor"] = factor
                        value.feature_options = {}
                        value.reduction = 0
                        value.surface = 0
                        if(value.definition instanceof Object){
                            if(value.definition.hasOwnProperty('label_position')){
                                if(value.definition.label_position){
                                    value.feature_options.label_position = attributes.data.definition.label_position
                                }
                            }
                        }
                        value.events = {
                            dblclick:function(){
                                console.log("DoubleClick On Item")
                            }
                        }
                        value.layer = "booth"
                        value.legacy = true
                        booth_ready.push(value)
                        // swf_map.add_feature(value)
                    })
                    $.each(floorplan_items,function(index,value){
                        value["factor"] = factor
                        value['background_color'] = value.color
                        if(value.definition){
                            if(value.definition instanceof Object){
                                if(value.definition.hasOwnProperty('fill_color')){
                                    value['background_color'] = value.definition.fill_color
                                }
                                if(value.definition.hasOwnProperty('stroke_color')){
                                    value['stroke_color'] = value.definition.stroke_color
                                }
                            }
                        }
                        value.layer = value.fli_layer_id
                        value.legacy = true
                    })
                    return booth_ready
                }
                add_items_v7(response_object)
            })
        }
