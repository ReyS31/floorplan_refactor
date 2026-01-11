<?php
// floorplan_lib case: element_to_path

            ?>
            <script id="temp_script_<?= $name ?>">
                /**
                 * Minified by jsDelivr using Terser v5.7.1.
                 * Original file: /npm/element-to-path@1.2.1/dist/element-to-path.umd.js
                 *
                 * Do NOT use SRI with dynamically generated files! More information: https://www.jsdelivr.com/using-sri-with-dynamic-files
                 */
                !function(t,e){"object"==typeof exports&&"undefined"!=typeof module?module.exports=e():"function"==typeof define&&define.amd?define(e):t.elementToPath=e()}(this,(function(){"use strict";const t=(t,e)=>/%$/.test(t)?100*t.replace("%","")/e:+t,e=t=>{const{points:e}=t;return((t,e=2)=>{let $=[];for(;t.length;)$.push(t.splice(0,e));return $})(e.trim().split(" ").reduce(((t,e)=>[...t,...e.includes(",")?e.split(","):""!==e.trim()?[e]:[]]),[]),2).map((([t,e],$)=>`${0===$?"M":"L"}${t} ${e}`))};return($,{nodeName:r="name",nodeAttrs:n="attributes"}={})=>{const o=$[r],i=$[n];let u;return"rect"===o&&(u=(e=>{const $=+e.width,r=+e.height,n=e.x?+e.x:0,o=e.y?+e.y:0;let i=e.rx||"auto",u=e.ry||"auto";"auto"===i&&"auto"===u?i=u=0:"auto"!==i&&"auto"===u?i=u=t(i,$):"auto"!==u&&"auto"===i?u=i=t(u,r):(i=t(i,$),u=t(u,r)),i>$/2&&(i=$/2),u>r/2&&(u=r/2);const s=i>0&&u>0;return[`M${n+i} ${o}`,"H"+(n+$-i),...s?[`A${i} ${u} 0 0 1 ${n+$} ${o+u}`]:[],"V"+(o+r-u),...s?[`A${i} ${u} 0 0 1 ${n+$-i} ${o+r}`]:[],`H${n+i}`,...s?[`A${i} ${u} 0 0 1 ${n} ${o+r-u}`]:[],`V${o+u}`,...s?[`A${i} ${u} 0 0 1 ${n+i} ${o}`]:[],"z"]})(i)),"circle"!==o&&"ellipse"!==o||(u=(t=>{const e=+t.cx,$=+t.cy,r=t.rx?+t.rx:+t.r,n=t.ry?+t.ry:+t.r;return[`M${e+r} ${$}`,`A${r} ${n} 0 0 1 ${e} ${$+n}`,`A${r} ${n} 0 0 1 ${e-r} ${$}`,`A${r} ${n} 0 0 1 ${e+r} ${$}`,"z"]})(i)),"line"===o&&(u=(({x1:t,y1:e,x2:$,y2:r})=>[`M${+t} ${+e}`,`L${+$} ${+r}`])(i)),"polyline"===o&&(u=e(i)),"polygon"===o&&(u=[...e(i),"Z"]),"path"===o?i.d:(t=>Array.isArray(t)?t.join(" "):"")(u)}}));
                //# sourceMappingURL=/sm/db6943efc1521907b9734f5a17df4da81ded231c31de6701a8029549c15ccd80.map
            </script>
            