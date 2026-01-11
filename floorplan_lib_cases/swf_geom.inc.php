<?php
// floorplan_lib case: swf_geom

            floorplan_lib('swf_class_utils');
            ?>
            <script id="temp_script_<?= $name ?>">
                !function(t){function e(t,e){_.biginteger_used=1,null!=t&&("number"==typeof t?this.fromString(Math.floor(t).toString(),10):null==e&&"string"!=typeof t?this.fromString(t,256):(-1!=t.indexOf(".")&&(t=t.substring(0,t.indexOf("."))),this.fromString(t,e)))}function i(){return new e(null)}function n(t,e){var i=b[t.charCodeAt(e)];return null==i?-1:i}function o(t){var e=i();return e.fromInt(t),e}function s(t){var e,i=1;return 0!=(e=t>>>16)&&(t=e,i+=16),0!=(e=t>>8)&&(t=e,i+=8),0!=(e=t>>4)&&(t=e,i+=4),0!=(e=t>>2)&&(t=e,i+=2),0!=t>>1&&(i+=1),i}function r(t){this.m=t}function l(t){this.m=t,this.mp=t.invDigit(),this.mpl=32767&this.mp,this.mph=this.mp>>15,this.um=(1<<t.DB-15)-1,this.mt2=2*t.t}function p(t,e){return t&e}function h(t,e){return t|e}function u(t,e){return t^e}function a(t,e){return t&~e}function d(){}function f(t){return t}function m(t){this.r2=i(),this.q3=i(),e.ONE.dlShiftTo(2*t.t,this.r2),this.mu=this.r2.divide(t),this.m=t}var c,y,x,I,v,g,P;c=-1!=(L=navigator.userAgent.toString().toLowerCase()).indexOf("chrome")&&-1==L.indexOf("chromium")?1:0,y=-1!=L.indexOf("chromium")?1:0,x=-1!=L.indexOf("safari")&&-1==L.indexOf("chrome")&&-1==L.indexOf("chromium")?1:0,I=-1!=L.indexOf("firefox")?1:0,L.indexOf("firefox/17"),L.indexOf("firefox/15"),L.indexOf("firefox/3"),v=-1!=L.indexOf("opera")?1:0,L.indexOf("msie 10"),L.indexOf("msie 9"),g=-1!=L.indexOf("msie 8")?1:0,P=-1!=L.indexOf("msie 7")?1:0;var E,L=-1!=L.indexOf("msie ")?1:0,_={biginteger_used:null};"Microsoft Internet Explorer"==navigator.appName?(e.prototype.am=function(t,e,i,n,o,s){var r=32767&e;for(e>>=15;0<=--s;){var l=32767&this[t],p=this[t++]>>15,h=e*l+p*r;o=((l=r*l+((32767&h)<<15)+i[n]+(1073741823&o))>>>30)+(h>>>15)+e*p+(o>>>30),i[n++]=1073741823&l}return o},E=30):"Netscape"!=navigator.appName?(e.prototype.am=function(t,e,i,n,o,s){for(;0<=--s;){var r=e*this[t++]+i[n]+o;o=Math.floor(r/67108864),i[n++]=67108863&r}return o},E=26):(e.prototype.am=function(t,e,i,n,o,s){var r=16383&e;for(e>>=14;0<=--s;){var l=16383&this[t],p=this[t++]>>14,h=e*l+p*r;o=((l=r*l+((16383&h)<<14)+i[n]+o)>>28)+(h>>14)+e*p,i[n++]=268435455&l}return o},E=28),e.prototype.DB=E,e.prototype.DM=(1<<E)-1,e.prototype.DV=1<<E,e.prototype.FV=Math.pow(2,52),e.prototype.F1=52-E,e.prototype.F2=2*E-52;var C,b=[];for(E=48,C=0;9>=C;++C)b[E++]=C;for(E=97,C=10;36>C;++C)b[E++]=C;for(E=65,C=10;36>C;++C)b[E++]=C;r.prototype.convert=function(t){return 0>t.s||0<=t.compareTo(this.m)?t.mod(this.m):t},r.prototype.revert=function(t){return t},r.prototype.reduce=function(t){t.divRemTo(this.m,null,t)},r.prototype.mulTo=function(t,e,i){t.multiplyTo(e,i),this.reduce(i)},r.prototype.sqrTo=function(t,e){t.squareTo(e),this.reduce(e)},l.prototype.convert=function(t){var n=i();return t.abs().dlShiftTo(this.m.t,n),n.divRemTo(this.m,null,n),0>t.s&&0<n.compareTo(e.ZERO)&&this.m.subTo(n,n),n},l.prototype.revert=function(t){var e=i();return t.copyTo(e),this.reduce(e),e},l.prototype.reduce=function(t){for(;t.t<=this.mt2;)t[t.t++]=0;for(var e=0;e<this.m.t;++e){var i,n=(i=32767&t[e])*this.mpl+((i*this.mph+(t[e]>>15)*this.mpl&this.um)<<15)&t.DM;for(t[i=e+this.m.t]+=this.m.am(0,n,t,e,0,this.m.t);t[i]>=t.DV;)t[i]-=t.DV,t[++i]++}t.clamp(),t.drShiftTo(this.m.t,t),0<=t.compareTo(this.m)&&t.subTo(this.m,t)},l.prototype.mulTo=function(t,e,i){t.multiplyTo(e,i),this.reduce(i)},l.prototype.sqrTo=function(t,e){t.squareTo(e),this.reduce(e)},e.prototype.copyTo=function(t){for(var e=this.t-1;0<=e;--e)t[e]=this[e];t.t=this.t,t.s=this.s},e.prototype.fromInt=function(t){this.t=1,this.s=0>t?-1:0,0<t?this[0]=t:-1>t?this[0]=t+DV:this.t=0},e.prototype.fromString=function(t,i){var o;if(16==i)o=4;else if(8==i)o=3;else if(256==i)o=8;else if(2==i)o=1;else if(32==i)o=5;else{if(4!=i)return void this.fromRadix(t,i);o=2}this.s=this.t=0;for(var s=t.length,r=!1,l=0;0<=--s;){var p=8==o?255&t[s]:n(t,s);0>p?"-"==t.charAt(s)&&(r=!0):(r=!1,0==l?this[this.t++]=p:l+o>this.DB?(this[this.t-1]|=(p&(1<<this.DB-l)-1)<<l,this[this.t++]=p>>this.DB-l):this[this.t-1]|=p<<l,(l+=o)>=this.DB&&(l-=this.DB))}8==o&&0!=(128&t[0])&&(this.s=-1,0<l&&(this[this.t-1]|=(1<<this.DB-l)-1<<l)),this.clamp(),r&&e.ZERO.subTo(this,this)},e.prototype.clamp=function(){for(var t=this.s&this.DM;0<this.t&&this[this.t-1]==t;)--this.t},e.prototype.dlShiftTo=function(t,e){var i;for(i=this.t-1;0<=i;--i)e[i+t]=this[i];for(i=t-1;0<=i;--i)e[i]=0;e.t=this.t+t,e.s=this.s},e.prototype.drShiftTo=function(t,e){for(var i=t;i<this.t;++i)e[i-t]=this[i];e.t=Math.max(this.t-t,0),e.s=this.s},e.prototype.lShiftTo=function(t,e){var i,n=t%this.DB,o=this.DB-n,s=(1<<o)-1,r=Math.floor(t/this.DB),l=this.s<<n&this.DM;for(i=this.t-1;0<=i;--i)e[i+r+1]=this[i]>>o|l,l=(this[i]&s)<<n;for(i=r-1;0<=i;--i)e[i]=0;e[r]=l,e.t=this.t+r+1,e.s=this.s,e.clamp()},e.prototype.rShiftTo=function(t,e){e.s=this.s;var i=Math.floor(t/this.DB);if(i>=this.t)e.t=0;else{var n=t%this.DB,o=this.DB-n,s=(1<<n)-1;e[0]=this[i]>>n;for(var r=i+1;r<this.t;++r)e[r-i-1]|=(this[r]&s)<<o,e[r-i]=this[r]>>n;0<n&&(e[this.t-i-1]|=(this.s&s)<<o),e.t=this.t-i,e.clamp()}},e.prototype.subTo=function(t,e){for(var i=0,n=0,o=Math.min(t.t,this.t);i<o;)n+=this[i]-t[i],e[i++]=n&this.DM,n>>=this.DB;if(t.t<this.t){for(n-=t.s;i<this.t;)n+=this[i],e[i++]=n&this.DM,n>>=this.DB;n+=this.s}else{for(n+=this.s;i<t.t;)n-=t[i],e[i++]=n&this.DM,n>>=this.DB;n-=t.s}e.s=0>n?-1:0,-1>n?e[i++]=this.DV+n:0<n&&(e[i++]=n),e.t=i,e.clamp()},e.prototype.multiplyTo=function(t,i){var n=this.abs(),o=t.abs(),s=n.t;for(i.t=s+o.t;0<=--s;)i[s]=0;for(s=0;s<o.t;++s)i[s+n.t]=n.am(0,o[s],i,s,0,n.t);i.s=0,i.clamp(),this.s!=t.s&&e.ZERO.subTo(i,i)},e.prototype.squareTo=function(t){for(var e=this.abs(),i=t.t=2*e.t;0<=--i;)t[i]=0;for(i=0;i<e.t-1;++i){var n=e.am(i,e[i],t,2*i,0,1);(t[i+e.t]+=e.am(i+1,2*e[i],t,2*i+1,n,e.t-i-1))>=e.DV&&(t[i+e.t]-=e.DV,t[i+e.t+1]=1)}0<t.t&&(t[t.t-1]+=e.am(i,e[i],t,2*i,0,1)),t.s=0,t.clamp()},e.prototype.divRemTo=function(t,n,o){var r=t.abs();if(!(0>=r.t)){var l=this.abs();if(l.t<r.t)null!=n&&n.fromInt(0),null!=o&&this.copyTo(o);else{null==o&&(o=i());var p=i(),h=this.s;t=t.s;var u=this.DB-s(r[r.t-1]);if(0<u?(r.lShiftTo(u,p),l.lShiftTo(u,o)):(r.copyTo(p),l.copyTo(o)),0!=(l=p[(r=p.t)-1])){var a=l*(1<<this.F1)+(1<r?p[r-2]>>this.F2:0),d=this.FV/a,f=(a=(1<<this.F1)/a,1<<this.F2),m=o.t,c=m-r,y=null==n?i():n;for(p.dlShiftTo(c,y),0<=o.compareTo(y)&&(o[o.t++]=1,o.subTo(y,o)),e.ONE.dlShiftTo(r,y),y.subTo(p,p);p.t<r;)p[p.t++]=0;for(;0<=--c;){var x=o[--m]==l?this.DM:Math.floor(o[m]*d+(o[m-1]+f)*a);if((o[m]+=p.am(0,x,o,c,0,r))<x)for(p.dlShiftTo(c,y),o.subTo(y,o);o[m]<--x;)o.subTo(y,o)}null!=n&&(o.drShiftTo(r,n),h!=t&&e.ZERO.subTo(n,n)),o.t=r,o.clamp(),0<u&&o.rShiftTo(u,o),0>h&&e.ZERO.subTo(o,o)}}}},e.prototype.invDigit=function(){if(1>this.t)return 0;var t,e=this[0];return 0==(1&e)?0:0<(t=(t=(t=(t=(t=3&e)*(2-(15&e)*t)&15)*(2-(255&e)*t)&255)*(2-((65535&e)*t&65535))&65535)*(2-e*t%this.DV)%this.DV)?this.DV-t:-t},e.prototype.isEven=function(){return 0==(0<this.t?1&this[0]:this.s)},e.prototype.exp=function(t,n){if(4294967295<t||1>t)return e.ONE;var o=i(),r=i(),l=n.convert(this),p=s(t)-1;for(l.copyTo(o);0<=--p;)if(n.sqrTo(o,r),0<(t&1<<p))n.mulTo(r,l,o);else{var h=o;o=r,r=h}return n.revert(o)},e.prototype.toString=function(t){if(0>this.s)return"-"+this.negate().toString(t);if(16==t)t=4;else if(8==t)t=3;else if(2==t)t=1;else if(32==t)t=5;else{if(4!=t)return this.toRadix(t);t=2}var e,i=(1<<t)-1,n=!1,o="",s=this.t,r=this.DB-s*this.DB%t;if(0<s--)for(r<this.DB&&0<(e=this[s]>>r)&&(n=!0,o="0123456789abcdefghijklmnopqrstuvwxyz".charAt(e));0<=s;)r<t?(e=(this[s]&(1<<r)-1)<<t-r,e|=this[--s]>>(r+=this.DB-t)):(e=this[s]>>(r-=t)&i,0>=r&&(r+=this.DB,--s)),0<e&&(n=!0),n&&(o+="0123456789abcdefghijklmnopqrstuvwxyz".charAt(e));return n?o:"0"},e.prototype.negate=function(){var t=i();return e.ZERO.subTo(this,t),t},e.prototype.abs=function(){return 0>this.s?this.negate():this},e.prototype.compareTo=function(t){if(0!=(e=this.s-t.s))return e;var e,i=this.t;if(0!=(e=i-t.t))return 0>this.s?-e:e;for(;0<=--i;)if(0!=(e=this[i]-t[i]))return e;return 0},e.prototype.bitLength=function(){return 0>=this.t?0:this.DB*(this.t-1)+s(this[this.t-1]^this.s&this.DM)},e.prototype.mod=function(t){var n=i();return this.abs().divRemTo(t,null,n),0>this.s&&0<n.compareTo(e.ZERO)&&t.subTo(n,n),n},e.prototype.modPowInt=function(t,e){var i;return i=256>t||e.isEven()?new r(e):new l(e),this.exp(t,i)},e.ZERO=o(0),e.ONE=o(1),d.prototype.convert=f,d.prototype.revert=f,d.prototype.mulTo=function(t,e,i){t.multiplyTo(e,i)},d.prototype.sqrTo=function(t,e){t.squareTo(e)},m.prototype.convert=function(t){if(0>t.s||t.t>2*this.m.t)return t.mod(this.m);if(0>t.compareTo(this.m))return t;var e=i();return t.copyTo(e),this.reduce(e),e},m.prototype.revert=function(t){return t},m.prototype.reduce=function(t){for(t.drShiftTo(this.m.t-1,this.r2),t.t>this.m.t+1&&(t.t=this.m.t+1,t.clamp()),this.mu.multiplyUpperTo(this.r2,this.m.t+1,this.q3),this.m.multiplyLowerTo(this.q3,this.m.t+1,this.r2);0>t.compareTo(this.r2);)t.dAddOffset(1,this.m.t+1);for(t.subTo(this.r2,t);0<=t.compareTo(this.m);)t.subTo(this.m,t)},m.prototype.mulTo=function(t,e,i){t.multiplyTo(e,i),this.reduce(i)},m.prototype.sqrTo=function(t,e){t.squareTo(e),this.reduce(e)};var S,w=[2,3,5,7,11,13,17,19,23,29,31,37,41,43,47,53,59,61,67,71,73,79,83,89,97,101,103,107,109,113,127,131,137,139,149,151,157,163,167,173,179,181,191,193,197,199,211,223,227,229,233,239,241,251,257,263,269,271,277,281,283,293,307,311,313,317,331,337,347,349,353,359,367,373,379,383,389,397,401,409,419,421,431,433,439,443,449,457,461,463,467,479,487,491,499,503,509,521,523,541,547,557,563,569,571,577,587,593,599,601,607,613,617,619,631,641,643,647,653,659,661,673,677,683,691,701,709,719,727,733,739,743,751,757,761,769,773,787,797,809,811,821,823,827,829,839,853,857,859,863,877,881,883,887,907,911,919,929,937,941,947,953,967,971,977,983,991,997],T=67108864/w[w.length-1];if(e.prototype.chunkSize=function(t){return Math.floor(Math.LN2*this.DB/Math.log(t))},e.prototype.toRadix=function(t){if(null==t&&(t=10),0==this.signum()||2>t||36<t)return"0";var e=this.chunkSize(t),n=o(e=Math.pow(t,e)),s=i(),r=i(),l="";for(this.divRemTo(n,s,r);0<s.signum();)l=(e+r.intValue()).toString(t).substr(1)+l,s.divRemTo(n,s,r);return r.intValue().toString(t)+l},e.prototype.fromRadix=function(t,i){this.fromInt(0),null==i&&(i=10);for(var o=this.chunkSize(i),s=Math.pow(i,o),r=!1,l=0,p=0,h=0;h<t.length;++h){var u=n(t,h);0>u?"-"==t.charAt(h)&&0==this.signum()&&(r=!0):(p=i*p+u,++l>=o&&(this.dMultiply(s),this.dAddOffset(p,0),p=l=0))}0<l&&(this.dMultiply(Math.pow(i,l)),this.dAddOffset(p,0)),r&&e.ZERO.subTo(this,this)},e.prototype.fromNumber=function(t,i,n){if("number"==typeof i)if(2>t)this.fromInt(1);else for(this.fromNumber(t,n),this.testBit(t-1)||this.bitwiseTo(e.ONE.shiftLeft(t-1),h,this),this.isEven()&&this.dAddOffset(1,0);!this.isProbablePrime(i);)this.dAddOffset(2,0),this.bitLength()>t&&this.subTo(e.ONE.shiftLeft(t-1),this);else{var o=7&t;(n=[]).length=1+(t>>3),i.nextBytes(n),n[0]=0<o?n[0]&(1<<o)-1:0,this.fromString(n,256)}},e.prototype.bitwiseTo=function(t,e,i){var n,o,s=Math.min(t.t,this.t);for(n=0;n<s;++n)i[n]=e(this[n],t[n]);if(t.t<this.t){for(o=t.s&this.DM,n=s;n<this.t;++n)i[n]=e(this[n],o);i.t=this.t}else{for(o=this.s&this.DM,n=s;n<t.t;++n)i[n]=e(o,t[n]);i.t=t.t}i.s=e(this.s,t.s),i.clamp()},e.prototype.changeBit=function(t,i){var n=e.ONE.shiftLeft(t);return this.bitwiseTo(n,i,n),n},e.prototype.addTo=function(t,e){for(var i=0,n=0,o=Math.min(t.t,this.t);i<o;)n+=this[i]+t[i],e[i++]=n&this.DM,n>>=this.DB;if(t.t<this.t){for(n+=t.s;i<this.t;)n+=this[i],e[i++]=n&this.DM,n>>=this.DB;n+=this.s}else{for(n+=this.s;i<t.t;)n+=t[i],e[i++]=n&this.DM,n>>=this.DB;n+=t.s}e.s=0>n?-1:0,0<n?e[i++]=n:-1>n&&(e[i++]=this.DV+n),e.t=i,e.clamp()},e.prototype.dMultiply=function(t){this[this.t]=this.am(0,t-1,this,0,0,this.t),++this.t,this.clamp()},e.prototype.dAddOffset=function(t,e){if(0!=t){for(;this.t<=e;)this[this.t++]=0;for(this[e]+=t;this[e]>=this.DV;)this[e]-=this.DV,++e>=this.t&&(this[this.t++]=0),++this[e]}},e.prototype.multiplyLowerTo=function(t,e,i){var n,o=Math.min(this.t+t.t,e);for(i.s=0,i.t=o;0<o;)i[--o]=0;for(n=i.t-this.t;o<n;++o)i[o+this.t]=this.am(0,t[o],i,o,0,this.t);for(n=Math.min(t.t,e);o<n;++o)this.am(0,t[o],i,o,0,e-o);i.clamp()},e.prototype.multiplyUpperTo=function(t,e,i){--e;var n=i.t=this.t+t.t-e;for(i.s=0;0<=--n;)i[n]=0;for(n=Math.max(e-this.t,0);n<t.t;++n)i[this.t+n-e]=this.am(e-n,t[n],i,0,0,this.t+n-e);i.clamp(),i.drShiftTo(1,i)},e.prototype.modInt=function(t){if(0>=t)return 0;var e=this.DV%t,i=0>this.s?t-1:0;if(0<this.t)if(0==e)i=this[0]%t;else for(var n=this.t-1;0<=n;--n)i=(e*i+this[n])%t;return i},e.prototype.millerRabin=function(t){var n=this.subtract(e.ONE),o=n.getLowestSetBit();if(0>=o)return!1;var s=n.shiftRight(o);(t=t+1>>1)>w.length&&(t=w.length);for(var r=i(),l=0;l<t;++l){r.fromInt(w[Math.floor(Math.random()*w.length)]);var p=r.modPow(s,this);if(0!=p.compareTo(e.ONE)&&0!=p.compareTo(n)){for(var h=1;h++<o&&0!=p.compareTo(n);)if(0==(p=p.modPowInt(2,this)).compareTo(e.ONE))return!1;if(0!=p.compareTo(n))return!1}}return!0},e.prototype.clone=function(){var t=i();return this.copyTo(t),t},e.prototype.intValue=function(){if(0>this.s){if(1==this.t)return this[0]-this.DV;if(0==this.t)return-1}else{if(1==this.t)return this[0];if(0==this.t)return 0}return(this[1]&(1<<32-this.DB)-1)<<this.DB|this[0]},e.prototype.byteValue=function(){return 0==this.t?this.s:this[0]<<24>>24},e.prototype.shortValue=function(){return 0==this.t?this.s:this[0]<<16>>16},e.prototype.signum=function(){return 0>this.s?-1:0>=this.t||1==this.t&&0>=this[0]?0:1},e.prototype.toByteArray=function(){var t=this.t,e=[];e[0]=this.s;var i,n=this.DB-t*this.DB%8,o=0;if(0<t--)for(n<this.DB&&(i=this[t]>>n)!=(this.s&this.DM)>>n&&(e[o++]=i|this.s<<this.DB-n);0<=t;)8>n?(i=(this[t]&(1<<n)-1)<<8-n,i|=this[--t]>>(n+=this.DB-8)):(i=this[t]>>(n-=8)&255,0>=n&&(n+=this.DB,--t)),0!=(128&i)&&(i|=-256),0==o&&(128&this.s)!=(128&i)&&++o,(0<o||i!=this.s)&&(e[o++]=i);return e},e.prototype.equals=function(t){return 0==this.compareTo(t)},e.prototype.min=function(t){return 0>this.compareTo(t)?this:t},e.prototype.max=function(t){return 0<this.compareTo(t)?this:t},e.prototype.and=function(t){var e=i();return this.bitwiseTo(t,p,e),e},e.prototype.or=function(t){var e=i();return this.bitwiseTo(t,h,e),e},e.prototype.xor=function(t){var e=i();return this.bitwiseTo(t,u,e),e},e.prototype.andNot=function(t){var e=i();return this.bitwiseTo(t,a,e),e},e.prototype.not=function(){for(var t=i(),e=0;e<this.t;++e)t[e]=this.DM&~this[e];return t.t=this.t,t.s=~this.s,t},e.prototype.shiftLeft=function(t){var e=i();return 0>t?this.rShiftTo(-t,e):this.lShiftTo(t,e),e},e.prototype.shiftRight=function(t){var e=i();return 0>t?this.lShiftTo(-t,e):this.rShiftTo(t,e),e},e.prototype.getLowestSetBit=function(){for(var t=0;t<this.t;++t)if(0!=this[t]){var e=t*this.DB;if(0==(t=this[t]))t=-1;else{var i=0;0==(65535&t)&&(t>>=16,i+=16),0==(255&t)&&(t>>=8,i+=8),0==(15&t)&&(t>>=4,i+=4),0==(3&t)&&(t>>=2,i+=2),0==(1&t)&&++i,t=i}return e+t}return 0>this.s?this.t*this.DB:-1},e.prototype.bitCount=function(){for(var t=0,e=this.s&this.DM,i=0;i<this.t;++i){for(var n=this[i]^e,o=0;0!=n;)n&=n-1,++o;t+=o}return t},e.prototype.testBit=function(t){var e=Math.floor(t/this.DB);return e>=this.t?0!=this.s:0!=(this[e]&1<<t%this.DB)},e.prototype.setBit=function(t){return this.changeBit(t,h)},e.prototype.clearBit=function(t){return this.changeBit(t,a)},e.prototype.flipBit=function(t){return this.changeBit(t,u)},e.prototype.add=function(t){var e=i();return this.addTo(t,e),e},e.prototype.subtract=function(t){var e=i();return this.subTo(t,e),e},e.prototype.multiply=function(t){var e=i();return this.multiplyTo(t,e),e},e.prototype.divide=function(t){var e=i();return this.divRemTo(t,e,null),e},e.prototype.remainder=function(t){var e=i();return this.divRemTo(t,null,e),e},e.prototype.divideAndRemainder=function(t){var e=i(),n=i();return this.divRemTo(t,e,n),[e,n]},e.prototype.modPow=function(t,e){var n,p,h=t.bitLength(),u=o(1);if(0>=h)return u;n=18>h?1:48>h?3:144>h?4:768>h?5:6,p=8>h?new r(e):e.isEven()?new m(e):new l(e);var a=[],d=3,f=n-1,c=(1<<n)-1;if(a[1]=p.convert(this),1<n)for(h=i(),p.sqrTo(a[1],h);d<=c;)a[d]=i(),p.mulTo(h,a[d-2],a[d]),d+=2;var y,x=t.t-1,I=!0,v=i();for(h=s(t[x])-1;0<=x;){for(h>=f?y=t[x]>>h-f&c:(y=(t[x]&(1<<h+1)-1)<<f-h,0<x&&(y|=t[x-1]>>this.DB+h-f)),d=n;0==(1&y);)y>>=1,--d;if(0>(h-=d)&&(h+=this.DB,--x),I)a[y].copyTo(u),I=!1;else{for(;1<d;)p.sqrTo(u,v),p.sqrTo(v,u),d-=2;0<d?p.sqrTo(u,v):(d=u,u=v,v=d),p.mulTo(v,a[y],u)}for(;0<=x&&0==(t[x]&1<<h);)p.sqrTo(u,v),d=u,u=v,v=d,0>--h&&(h=this.DB-1,--x)}return p.revert(u)},e.prototype.modInverse=function(t){var i=t.isEven();if(this.isEven()&&i||0==t.signum())return e.ZERO;for(var n=t.clone(),s=this.clone(),r=o(1),l=o(0),p=o(0),h=o(1);0!=n.signum();){for(;n.isEven();)n.rShiftTo(1,n),i?(r.isEven()&&l.isEven()||(r.addTo(this,r),l.subTo(t,l)),r.rShiftTo(1,r)):l.isEven()||l.subTo(t,l),l.rShiftTo(1,l);for(;s.isEven();)s.rShiftTo(1,s),i?(p.isEven()&&h.isEven()||(p.addTo(this,p),h.subTo(t,h)),p.rShiftTo(1,p)):h.isEven()||h.subTo(t,h),h.rShiftTo(1,h);0<=n.compareTo(s)?(n.subTo(s,n),i&&r.subTo(p,r),l.subTo(h,l)):(s.subTo(n,s),i&&p.subTo(r,p),h.subTo(l,h))}return 0!=s.compareTo(e.ONE)?e.ZERO:0<=h.compareTo(t)?h.subtract(t):0>h.signum()?(h.addTo(t,h),0>h.signum()?h.add(t):h):h},e.prototype.pow=function(t){return this.exp(t,new d)},e.prototype.gcd=function(t){var e=0>this.s?this.negate():this.clone();if(t=0>t.s?t.negate():t.clone(),0>e.compareTo(t)){var i=e;e=t;t=i}i=e.getLowestSetBit();var n=t.getLowestSetBit();if(0>n)return e;for(i<n&&(n=i),0<n&&(e.rShiftTo(n,e),t.rShiftTo(n,t));0<e.signum();)0<(i=e.getLowestSetBit())&&e.rShiftTo(i,e),0<(i=t.getLowestSetBit())&&t.rShiftTo(i,t),0<=e.compareTo(t)?(e.subTo(t,e),e.rShiftTo(1,e)):(t.subTo(e,t),t.rShiftTo(1,t));return 0<n&&t.lShiftTo(n,t),t},e.prototype.isProbablePrime=function(t){var e,i=this.abs();if(1==i.t&&i[0]<=w[w.length-1]){for(e=0;e<w.length;++e)if(i[0]==w[e])return!0;return!1}if(i.isEven())return!1;for(e=1;e<w.length;){for(var n=w[e],o=e+1;o<w.length&&n<T;)n*=w[o++];for(n=i.modInt(n);e<o;)if(0==n%w[e++])return!1}return i.millerRabin(t)},e.prototype.square=function(){var t=i();return this.squareTo(t),t},_.Math_Abs_Int64=_.Math_Abs_Int32=_.Math_Abs_Double=function(t){return Math.abs(t)},_.Math_Max_Int32_Int32=function(t,e){return Math.max(t,e)},_.Cast_Int32=L||v||x?function(t){return 0|t}:function(t){return~~t},_.Cast_Int64=c?function(t){return-2147483648>t||2147483647<t?0>t?Math.ceil(t):Math.floor(t):~~t}:I&&"function"==typeof Number.toInteger?function(t){return Number.toInteger(t)}:P||g?function(t){return parseInt(t,10)}:L?function(t){return-2147483648>t||2147483647<t?0>t?Math.ceil(t):Math.floor(t):0|t}:function(t){return 0>t?Math.ceil(t):Math.floor(t)},_.Clear=function(t){t.length=0},_.MaxSteps=64,_.PI=3.141592653589793,_.PI2=6.283185307179586,_.IntPoint=function(){var t=arguments;1==t.length&&(this.X=t[0].X,this.Y=t[0].Y),2==t.length&&(this.X=t[0],this.Y=t[1])},_.IntRect=function(){var t=arguments;if(4==t.length){var e=t[1],i=t[2],n=t[3];this.left=t[0],this.top=e,this.right=i,this.bottom=n}else this.bottom=this.right=this.top=this.left=0},_.Polygon=function(){return[]},_.Polygons=function(){return[[]]},_.ExPolygon=function(){this.holes=this.outer=null},_.ClipType={ctIntersection:0,ctUnion:1,ctDifference:2,ctXor:3},_.PolyType={ptSubject:0,ptClip:1},_.PolyFillType={pftEvenOdd:0,pftNonZero:1,pftPositive:2,pftNegative:3},_.JoinType={jtSquare:0,jtRound:1,jtMiter:2},_.EdgeSide={esLeft:1,esRight:2},_.Protects={ipNone:0,ipLeft:1,ipRight:2,ipBoth:3},_.Direction={dRightToLeft:0,dLeftToRight:1},_.TEdge=function(){this.tmpX=this.deltaY=this.deltaX=this.dx=this.ytop=this.xtop=this.ycurr=this.xcurr=this.ybot=this.xbot=0,this.polyType=_.PolyType.ptSubject,this.side=null,this.outIdx=this.windCnt2=this.windCnt=this.windDelta=0,this.prevInSEL=this.nextInSEL=this.prevInAEL=this.nextInAEL=this.nextInLML=this.prev=this.next=null},_.IntersectNode=function(){this.next=this.pt=this.edge2=this.edge1=null},_.LocalMinima=function(){this.Y=0,this.next=this.rightBound=this.leftBound=null},_.Scanbeam=function(){this.Y=0,this.next=null},_.OutRec=function(){this.idx=0,this.isHole=!1,this.bottomPt=this.pts=this.AppendLink=this.FirstLeft=null},_.OutPt=function(){this.idx=0,this.prev=this.next=this.pt=null},_.JoinRec=function(){this.pt1b=this.pt1a=null,this.poly1Idx=0,this.pt2b=this.pt2a=null,this.poly2Idx=0},_.HorzJoinRec=function(){this.edge=null,this.savedIdx=0},_.ClipperBase=function(){this.m_CurrentLM=this.m_MinimaList=null,this.m_edges=[[]],this.m_UseFullRange=!1},_.ClipperBase.horizontal=-9007199254740992,_.ClipperBase.loRange=47453132,_.ClipperBase.hiRange=0xfffffffffffff,_.ClipperBase.PointsEqual=function(t,e){return t.X==e.X&&t.Y==e.Y},_.ClipperBase.prototype.PointIsVertex=function(t,e){var i=e;do{if(_.ClipperBase.PointsEqual(i.pt,t))return!0;i=i.next}while(i!=e);return!1},_.ClipperBase.prototype.PointInPolygon=function(t,i,n){var o=i,s=!1;if(n)do{(o.pt.Y<=t.Y&&t.Y<o.prev.pt.Y||o.prev.pt.Y<=t.Y&&t.Y<o.pt.Y)&&0>new e(t.X-o.pt.X).compareTo(new e(o.prev.pt.X-o.pt.X).multiply(new e(t.Y-o.pt.Y)).divide(new e(o.prev.pt.Y-o.pt.Y)))&&(s=!s),o=o.next}while(o!=i);else do{(o.pt.Y<=t.Y&&t.Y<o.prev.pt.Y||o.prev.pt.Y<=t.Y&&t.Y<o.pt.Y)&&t.X-o.pt.X<(o.prev.pt.X-o.pt.X)*(t.Y-o.pt.Y)/(o.prev.pt.Y-o.pt.Y)&&(s=!s),o=o.next}while(o!=i);return s},_.ClipperBase.prototype.SlopesEqual=function(){var t,i,n,o,s=arguments;return 3==s.length?(t=s[0],i=s[1],(s=s[2])?new e(t.deltaY).multiply(new e(i.deltaX)).toString()==new e(t.deltaX).multiply(new e(i.deltaY)).toString():t.deltaY*i.deltaX==t.deltaX*i.deltaY):4==s.length?(t=s[0],i=s[1],n=s[2],(s=s[3])?new e(t.Y-i.Y).multiply(new e(i.X-n.X)).toString()==new e(t.X-i.X).multiply(new e(i.Y-n.Y)).toString():0==(t.Y-i.Y)*(i.X-n.X)-(t.X-i.X)*(i.Y-n.Y)):5==s.length?(t=s[0],i=s[1],n=s[2],o=s[3],(s=s[4])?new e(t.Y-i.Y).multiply(new e(n.X-o.X)).toString()==new e(t.X-i.X).multiply(new e(n.Y-o.Y)).toString():0==(t.Y-i.Y)*(n.X-o.X)-(t.X-i.X)*(n.Y-o.Y)):void 0},_.ClipperBase.prototype.Clear=function(){this.DisposeLocalMinimaList();for(var t=0;t<this.m_edges.length;++t){for(var e=0;e<this.m_edges[t].length;++e)this.m_edges[t][e]=null;_.Clear(this.m_edges[t])}_.Clear(this.m_edges),this.m_UseFullRange=!1},_.ClipperBase.prototype.DisposeLocalMinimaList=function(){for(;null!=this.m_MinimaList;){var t=this.m_MinimaList.next;this.m_MinimaList=null,this.m_MinimaList=t}this.m_CurrentLM=null},_.ClipperBase.prototype.AddPolygons=function(t,e){var i=!1,n=!1;if(!(t instanceof Array))return i;for(var o=0;o<t.length;++o)if((n=this.AddPolygon(t[o],e,!0))&&"exceed"!=n)i=!0;else if("exceed"==n)break;return"exceed"==n&&_.Error("Coordinate exceeds range bounds in AddPolygons()."),i},_.ClipperBase.prototype.AddPolygon=function(t,e,i){if(!(t instanceof Array))return!1;var n=t.length;if(3>n)return!1;var o=new _.Polygon;o.push(new _.IntPoint(t[0].X,t[0].Y));var s,r=0,l=!1;for(s=1;s<n;++s){var p;if(p=this.m_UseFullRange?_.ClipperBase.hiRange:_.ClipperBase.loRange,_.Math_Abs_Int64(t[s].X)>p||_.Math_Abs_Int64(t[s].Y)>p){if(_.Math_Abs_Int64(t[s].X)>_.ClipperBase.hiRange||_.Math_Abs_Int64(t[s].Y)>_.ClipperBase.hiRange){if(void 0!==i)return"exceed";l=!0;break}this.m_UseFullRange=!0}_.ClipperBase.PointsEqual(o[r],t[s])||(0<r&&this.SlopesEqual(o[r-1],o[r],t[s],this.m_UseFullRange)?_.ClipperBase.PointsEqual(o[r-1],t[s])&&r--:r++,r<o.length?o[r]=t[s]:o.push(new _.IntPoint(t[s].X,t[s].Y)))}if(l&&void 0===i&&_.Error("Coordinate exceeds range bounds in AddPolygon()"),2>r)return!1;for(n=r+1;2<n;){if(_.ClipperBase.PointsEqual(o[r],o[0]))r--;else if(_.ClipperBase.PointsEqual(o[0],o[1])||this.SlopesEqual(o[r],o[0],o[1],this.m_UseFullRange))o[0]=o[r--];else if(this.SlopesEqual(o[r-1],o[r],o[0],this.m_UseFullRange))r--;else{if(!this.SlopesEqual(o[0],o[1],o[2],this.m_UseFullRange))break;for(s=2;s<=r;++s)o[s-1]=o[s];r--}n--}if(3>n)return!1;for(t=[],s=0;s<n;s++)t.push(new _.TEdge);for(this.m_edges.push(t),t[0].xcurr=o[0].X,t[0].ycurr=o[0].Y,this.InitEdge(t[n-1],t[0],t[n-2],o[n-1],e),s=n-2;0<s;--s)this.InitEdge(t[s],t[s+1],t[s-1],o[s],e);this.InitEdge(t[0],t[1],t[n-1],o[0],e),n=e=t[0];do{e.xcurr=e.xbot,e.ycurr=e.ybot,e.ytop<n.ytop&&(n=e),e=e.next}while(e!=t[0]);0<n.windDelta&&(n=n.next),n.dx==_.ClipperBase.horizontal&&(n=n.next),e=n;do{e=this.AddBoundsToLML(e)}while(e!=n);return!0},_.ClipperBase.prototype.InitEdge=function(t,e,i,n,o){t.next=e,t.prev=i,t.xcurr=n.X,t.ycurr=n.Y,t.ycurr>=t.next.ycurr?(t.xbot=t.xcurr,t.ybot=t.ycurr,t.xtop=t.next.xcurr,t.ytop=t.next.ycurr,t.windDelta=1):(t.xtop=t.xcurr,t.ytop=t.ycurr,t.xbot=t.next.xcurr,t.ybot=t.next.ycurr,t.windDelta=-1),this.SetDx(t),t.polyType=o,t.outIdx=-1},_.ClipperBase.prototype.SetDx=function(t){t.deltaX=t.xtop-t.xbot,t.deltaY=t.ytop-t.ybot,t.dx=0==t.deltaY?_.ClipperBase.horizontal:t.deltaX/t.deltaY},_.ClipperBase.prototype.AddBoundsToLML=function(t){for(t.nextInLML=null,t=t.next;;){if(t.dx==_.ClipperBase.horizontal){if(t.next.ytop<t.ytop&&t.next.xbot>t.prev.xbot)break;t.xtop!=t.prev.xbot&&this.SwapX(t),t.nextInLML=t.prev}else{if(t.ycurr==t.prev.ycurr)break;t.nextInLML=t.prev}t=t.next}var e=new _.LocalMinima;for(e.next=null,e.Y=t.prev.ybot,t.dx==_.ClipperBase.horizontal?(t.xbot!=t.prev.xbot&&this.SwapX(t),e.leftBound=t.prev,e.rightBound=t):t.dx<t.prev.dx?(e.leftBound=t.prev,e.rightBound=t):(e.leftBound=t,e.rightBound=t.prev),e.leftBound.side=_.EdgeSide.esLeft,e.rightBound.side=_.EdgeSide.esRight,this.InsertLocalMinima(e);t.next.ytop!=t.ytop||t.next.dx==_.ClipperBase.horizontal;)(t=t.nextInLML=t.next).dx==_.ClipperBase.horizontal&&t.xbot!=t.prev.xtop&&this.SwapX(t);return t.next},_.ClipperBase.prototype.InsertLocalMinima=function(t){if(null==this.m_MinimaList)this.m_MinimaList=t;else if(t.Y>=this.m_MinimaList.Y)t.next=this.m_MinimaList,this.m_MinimaList=t;else{for(var e=this.m_MinimaList;null!=e.next&&t.Y<e.next.Y;)e=e.next;t.next=e.next,e.next=t}},_.ClipperBase.prototype.PopLocalMinima=function(){null!=this.m_CurrentLM&&(this.m_CurrentLM=this.m_CurrentLM.next)},_.ClipperBase.prototype.SwapX=function(t){t.xcurr=t.xtop,t.xtop=t.xbot,t.xbot=t.xcurr},_.ClipperBase.prototype.Reset=function(){for(var t=this.m_CurrentLM=this.m_MinimaList;null!=t;){for(var e=t.leftBound;null!=e;)e.xcurr=e.xbot,e.ycurr=e.ybot,e.side=_.EdgeSide.esLeft,e.outIdx=-1,e=e.nextInLML;for(e=t.rightBound;null!=e;)e.xcurr=e.xbot,e.ycurr=e.ybot,e.side=_.EdgeSide.esRight,e.outIdx=-1,e=e.nextInLML;t=t.next}},_.ClipperBase.prototype.GetBounds=function(){var t=new _.IntRect,e=this.m_MinimaList;if(null==e)return t;for(t.left=e.leftBound.xbot,t.top=e.leftBound.ybot,t.right=e.leftBound.xbot,t.bottom=e.leftBound.ybot;null!=e;){e.leftBound.ybot>t.bottom&&(t.bottom=e.leftBound.ybot);for(var i=e.leftBound;;){for(var n=i;null!=i.nextInLML;)i.xbot<t.left&&(t.left=i.xbot),i.xbot>t.right&&(t.right=i.xbot),i=i.nextInLML;if(i.xbot<t.left&&(t.left=i.xbot),i.xbot>t.right&&(t.right=i.xbot),i.xtop<t.left&&(t.left=i.xtop),i.xtop>t.right&&(t.right=i.xtop),i.ytop<t.top&&(t.top=i.ytop),n!=e.leftBound)break;i=e.rightBound}e=e.next}return t},_.Clipper=function(){this.m_PolyOuts=null,this.m_ClipType=_.ClipType.ctIntersection,this.m_IntersectNodes=this.m_SortedEdges=this.m_ActiveEdges=this.m_Scanbeam=null,this.m_ExecuteLocked=!1,this.m_SubjFillType=this.m_ClipFillType=_.PolyFillType.pftEvenOdd,this.m_HorizJoins=this.m_Joins=null,this.m_UsingExPolygons=this.m_ReverseOutput=!1,_.ClipperBase.call(this),this.m_IntersectNodes=this.m_SortedEdges=this.m_ActiveEdges=this.m_Scanbeam=null,this.m_ExecuteLocked=!1,this.m_PolyOuts=[],this.m_Joins=[],this.m_HorizJoins=[],this.m_UsingExPolygons=this.m_ReverseOutput=!1},_.Clipper.prototype.Clear=function(){0!=this.m_edges.length&&(this.DisposeAllPolyPts(),_.ClipperBase.prototype.Clear.call(this))},_.Clipper.prototype.DisposeScanbeamList=function(){for(;null!=this.m_Scanbeam;){var t=this.m_Scanbeam.next;this.m_Scanbeam=null,this.m_Scanbeam=t}},_.Clipper.prototype.Reset=function(){_.ClipperBase.prototype.Reset.call(this),this.m_SortedEdges=this.m_ActiveEdges=this.m_Scanbeam=null,this.DisposeAllPolyPts();for(var t=this.m_MinimaList;null!=t;)this.InsertScanbeam(t.Y),this.InsertScanbeam(t.leftBound.ytop),t=t.next},_.Clipper.prototype.get_ReverseSolution=function(){return this.m_ReverseOutput},_.Clipper.prototype.set_ReverseSolution=function(t){this.m_ReverseOutput=t},_.Clipper.prototype.InsertScanbeam=function(t){var e;if(null==this.m_Scanbeam)this.m_Scanbeam=new _.Scanbeam,this.m_Scanbeam.next=null,this.m_Scanbeam.Y=t;else if(t>this.m_Scanbeam.Y)(e=new _.Scanbeam).Y=t,e.next=this.m_Scanbeam,this.m_Scanbeam=e;else{for(var i=this.m_Scanbeam;null!=i.next&&t<=i.next.Y;)i=i.next;t!=i.Y&&((e=new _.Scanbeam).Y=t,e.next=i.next,i.next=e)}},_.Clipper.prototype.Execute=function(t,e,i,n){var o;if(2==arguments.length&&(n=i=_.PolyFillType.pftEvenOdd),e.hasOwnProperty("outer")){if(this.m_ExecuteLocked)return!1;this.m_ExecuteLocked=!0,_.Clear(e),this.m_SubjFillType=i,this.m_ClipFillType=n,this.m_ClipType=t,this.m_UsingExPolygons=!0,(o=this.ExecuteInternal())&&this.BuildResultEx(e)}else{if(this.m_ExecuteLocked)return!1;this.m_ExecuteLocked=!0,_.Clear(e),this.m_SubjFillType=i,this.m_ClipFillType=n,this.m_ClipType=t,this.m_UsingExPolygons=!1,(o=this.ExecuteInternal())&&this.BuildResult(e)}return this.m_ExecuteLocked=!1,o},_.Clipper.prototype.PolySort=function(t,e){if(t==e)return 0;if(null==t.pts||null==e.pts)return null==t.pts!=(null==e.pts)?null==t.pts?1:-1:0;var i=(t.isHole?t.FirstLeft.idx:t.idx)-(e.isHole?e.FirstLeft.idx:e.idx);return 0==i&&t.isHole!=e.isHole?t.isHole?1:-1:i},_.Clipper.prototype.FindAppendLinkEnd=function(t){for(;null!=t.AppendLink;)t=t.AppendLink;return t},_.Clipper.prototype.FixHoleLinkage=function(t){var e;t==(e=null!=t.bottomPt?this.m_PolyOuts[t.bottomPt.idx].FirstLeft:t.FirstLeft)&&_.Error("HoleLinkage error"),null!=e&&(null!=e.AppendLink&&(e=this.FindAppendLinkEnd(e)),e==t?e=null:e.isHole&&(this.FixHoleLinkage(e),e=e.FirstLeft)),t.FirstLeft=e,null==e&&(t.isHole=!1),t.AppendLink=null},_.Clipper.prototype.ExecuteInternal=function(){var t;try{if(this.Reset(),null==this.m_CurrentLM)return!0;var e=this.PopScanbeam();do{this.InsertLocalMinimaIntoAEL(e),_.Clear(this.m_HorizJoins),this.ProcessHorizontals();var i=this.PopScanbeam();if(!(t=this.ProcessIntersections(e,i)))break;this.ProcessEdgesAtTopOfScanbeam(i),e=i}while(null!=this.m_Scanbeam)}catch(e){t=!1}if(t){for(i=0;i<this.m_PolyOuts.length;i++)null!=(e=this.m_PolyOuts[i]).pts&&(this.FixupOutPolygon(e),null!=e.pts&&(e.isHole&&this.m_UsingExPolygons&&this.FixHoleLinkage(e),(e.isHole^this.m_ReverseOutput)==0<this.Area(e,this.m_UseFullRange)&&this.ReversePolyPtLinks(e.pts)));this.JoinCommonEdges(),this.m_UsingExPolygons&&this.m_PolyOuts.sort(this.PolySort)}return _.Clear(this.m_Joins),_.Clear(this.m_HorizJoins),t},_.Clipper.prototype.PopScanbeam=function(){var t=this.m_Scanbeam.Y;return this.m_Scanbeam=this.m_Scanbeam.next,t},_.Clipper.prototype.DisposeAllPolyPts=function(){for(var t=0;t<this.m_PolyOuts.length;++t)this.DisposeOutRec(t);_.Clear(this.m_PolyOuts)},_.Clipper.prototype.DisposeOutRec=function(t){var e=this.m_PolyOuts[t];null!=e.pts&&this.DisposeOutPts(e.pts),this.m_PolyOuts[t]=null},_.Clipper.prototype.DisposeOutPts=function(t){if(null!=t)for(t.prev.next=null;null!=t;)t=t.next},_.Clipper.prototype.AddJoin=function(t,e,i,n){var o=new _.JoinRec;o.poly1Idx=0<=i?i:t.outIdx,o.pt1a=new _.IntPoint(t.xcurr,t.ycurr),o.pt1b=new _.IntPoint(t.xtop,t.ytop),o.poly2Idx=0<=n?n:e.outIdx,o.pt2a=new _.IntPoint(e.xcurr,e.ycurr),o.pt2b=new _.IntPoint(e.xtop,e.ytop),this.m_Joins.push(o)},_.Clipper.prototype.AddHorzJoin=function(t,e){var i=new _.HorzJoinRec;i.edge=t,i.savedIdx=e,this.m_HorizJoins.push(i)},_.Clipper.prototype.InsertLocalMinimaIntoAEL=function(t){for(var e,i;null!=this.m_CurrentLM&&this.m_CurrentLM.Y==t;){var n=this.m_CurrentLM.leftBound,o=this.m_CurrentLM.rightBound;if(this.InsertEdgeIntoAEL(n),this.InsertScanbeam(n.ytop),this.InsertEdgeIntoAEL(o),this.IsEvenOddFillType(n)?(n.windDelta=1,o.windDelta=1):o.windDelta=-n.windDelta,this.SetWindingCount(n),o.windCnt=n.windCnt,o.windCnt2=n.windCnt2,o.dx==_.ClipperBase.horizontal?(this.AddEdgeToSEL(o),this.InsertScanbeam(o.nextInLML.ytop)):this.InsertScanbeam(o.ytop),this.IsContributing(n)&&this.AddLocalMinPoly(n,o,new _.IntPoint(n.xcurr,this.m_CurrentLM.Y)),0<=o.outIdx&&o.dx==_.ClipperBase.horizontal)for(var s=0;s<this.m_HorizJoins.length;s++){e=new _.IntPoint,i=new _.IntPoint;var r=this.m_HorizJoins[s];e={Value:e},i={Value:i},this.GetOverlapSegment(new _.IntPoint(r.edge.xbot,r.edge.ybot),new _.IntPoint(r.edge.xtop,r.edge.ytop),new _.IntPoint(o.xbot,o.ybot),new _.IntPoint(o.xtop,o.ytop),e,i)&&this.AddJoin(r.edge,o,r.savedIdx,-1)}if(n.nextInAEL!=o)for(0<=o.outIdx&&0<=o.prevInAEL.outIdx&&this.SlopesEqual(o.prevInAEL,o,this.m_UseFullRange)&&this.AddJoin(o,o.prevInAEL,-1,-1),i=n.nextInAEL,e=new _.IntPoint(n.xcurr,n.ycurr);i!=o;)null==i&&_.Error("InsertLocalMinimaIntoAEL: missing rightbound!"),this.IntersectEdges(o,i,e,_.Protects.ipNone),i=i.nextInAEL;this.PopLocalMinima()}},_.Clipper.prototype.InsertEdgeIntoAEL=function(t){if(t.prevInAEL=null,t.nextInAEL=null,null==this.m_ActiveEdges)this.m_ActiveEdges=t;else if(this.E2InsertsBeforeE1(this.m_ActiveEdges,t))t.nextInAEL=this.m_ActiveEdges,this.m_ActiveEdges=this.m_ActiveEdges.prevInAEL=t;else{for(var e=this.m_ActiveEdges;null!=e.nextInAEL&&!this.E2InsertsBeforeE1(e.nextInAEL,t);)e=e.nextInAEL;t.nextInAEL=e.nextInAEL,null!=e.nextInAEL&&(e.nextInAEL.prevInAEL=t),t.prevInAEL=e,e.nextInAEL=t}},_.Clipper.prototype.E2InsertsBeforeE1=function(t,e){return e.xcurr==t.xcurr?e.dx>t.dx:e.xcurr<t.xcurr},_.Clipper.prototype.IsEvenOddFillType=function(t){return t.polyType==_.PolyType.ptSubject?this.m_SubjFillType==_.PolyFillType.pftEvenOdd:this.m_ClipFillType==_.PolyFillType.pftEvenOdd},_.Clipper.prototype.IsEvenOddAltFillType=function(t){return t.polyType==_.PolyType.ptSubject?this.m_ClipFillType==_.PolyFillType.pftEvenOdd:this.m_SubjFillType==_.PolyFillType.pftEvenOdd},_.Clipper.prototype.IsContributing=function(t){var e,i;switch(t.polyType==_.PolyType.ptSubject?(e=this.m_SubjFillType,i=this.m_ClipFillType):(e=this.m_ClipFillType,i=this.m_SubjFillType),e){case _.PolyFillType.pftEvenOdd:case _.PolyFillType.pftNonZero:if(1!=_.Math_Abs_Int32(t.windCnt))return!1;break;case _.PolyFillType.pftPositive:if(1!=t.windCnt)return!1;break;default:if(-1!=t.windCnt)return!1}switch(this.m_ClipType){case _.ClipType.ctIntersection:switch(i){case _.PolyFillType.pftEvenOdd:case _.PolyFillType.pftNonZero:return 0!=t.windCnt2;case _.PolyFillType.pftPositive:return 0<t.windCnt2;default:return 0>t.windCnt2}case _.ClipType.ctUnion:switch(i){case _.PolyFillType.pftEvenOdd:case _.PolyFillType.pftNonZero:return 0==t.windCnt2;case _.PolyFillType.pftPositive:return 0>=t.windCnt2;default:return 0<=t.windCnt2}case _.ClipType.ctDifference:if(t.polyType==_.PolyType.ptSubject)switch(i){case _.PolyFillType.pftEvenOdd:case _.PolyFillType.pftNonZero:return 0==t.windCnt2;case _.PolyFillType.pftPositive:return 0>=t.windCnt2;default:return 0<=t.windCnt2}else switch(i){case _.PolyFillType.pftEvenOdd:case _.PolyFillType.pftNonZero:return 0!=t.windCnt2;case _.PolyFillType.pftPositive:return 0<t.windCnt2;default:return 0>t.windCnt2}}return!0},_.Clipper.prototype.SetWindingCount=function(t){for(var e=t.prevInAEL;null!=e&&e.polyType!=t.polyType;)e=e.prevInAEL;if(null==e?(t.windCnt=t.windDelta,t.windCnt2=0,e=this.m_ActiveEdges):(t.windCnt=this.IsEvenOddFillType(t)?1:0>e.windCnt*e.windDelta?1<_.Math_Abs_Int32(e.windCnt)?0>e.windDelta*t.windDelta?e.windCnt:e.windCnt+t.windDelta:e.windCnt+e.windDelta+t.windDelta:1<_.Math_Abs_Int32(e.windCnt)&&0>e.windDelta*t.windDelta||0==e.windCnt+t.windDelta?e.windCnt:e.windCnt+t.windDelta,t.windCnt2=e.windCnt2,e=e.nextInAEL),this.IsEvenOddAltFillType(t))for(;e!=t;)t.windCnt2=0==t.windCnt2?1:0,e=e.nextInAEL;else for(;e!=t;)t.windCnt2+=e.windDelta,e=e.nextInAEL},_.Clipper.prototype.AddEdgeToSEL=function(t){null==this.m_SortedEdges?(this.m_SortedEdges=t,t.prevInSEL=null,t.nextInSEL=null):(t.nextInSEL=this.m_SortedEdges,t.prevInSEL=null,this.m_SortedEdges=this.m_SortedEdges.prevInSEL=t)},_.Clipper.prototype.CopyAELToSEL=function(){var t=this.m_ActiveEdges;if(this.m_SortedEdges=t,null!=this.m_ActiveEdges)for(this.m_SortedEdges.prevInSEL=null,t=t.nextInAEL;null!=t;)t.prevInSEL=t.prevInAEL,t.prevInSEL.nextInSEL=t,t.nextInSEL=null,t=t.nextInAEL},_.Clipper.prototype.SwapPositionsInAEL=function(t,e){var i,n;(null!=t.nextInAEL||null!=t.prevInAEL)&&(null!=e.nextInAEL||null!=e.prevInAEL)&&(t.nextInAEL==e?(null!=(i=e.nextInAEL)&&(i.prevInAEL=t),null!=(n=t.prevInAEL)&&(n.nextInAEL=e),e.prevInAEL=n,e.nextInAEL=t,t.prevInAEL=e,t.nextInAEL=i):e.nextInAEL==t?(null!=(i=t.nextInAEL)&&(i.prevInAEL=e),null!=(n=e.prevInAEL)&&(n.nextInAEL=t),t.prevInAEL=n,t.nextInAEL=e,e.prevInAEL=t,e.nextInAEL=i):(i=t.nextInAEL,n=t.prevInAEL,t.nextInAEL=e.nextInAEL,null!=t.nextInAEL&&(t.nextInAEL.prevInAEL=t),t.prevInAEL=e.prevInAEL,null!=t.prevInAEL&&(t.prevInAEL.nextInAEL=t),e.nextInAEL=i,null!=e.nextInAEL&&(e.nextInAEL.prevInAEL=e),e.prevInAEL=n,null!=e.prevInAEL&&(e.prevInAEL.nextInAEL=e)),null==t.prevInAEL?this.m_ActiveEdges=t:null==e.prevInAEL&&(this.m_ActiveEdges=e))},_.Clipper.prototype.SwapPositionsInSEL=function(t,e){var i,n;(null!=t.nextInSEL||null!=t.prevInSEL)&&(null!=e.nextInSEL||null!=e.prevInSEL)&&(t.nextInSEL==e?(null!=(i=e.nextInSEL)&&(i.prevInSEL=t),null!=(n=t.prevInSEL)&&(n.nextInSEL=e),e.prevInSEL=n,e.nextInSEL=t,t.prevInSEL=e,t.nextInSEL=i):e.nextInSEL==t?(null!=(i=t.nextInSEL)&&(i.prevInSEL=e),null!=(n=e.prevInSEL)&&(n.nextInSEL=t),t.prevInSEL=n,t.nextInSEL=e,e.prevInSEL=t,e.nextInSEL=i):(i=t.nextInSEL,n=t.prevInSEL,t.nextInSEL=e.nextInSEL,null!=t.nextInSEL&&(t.nextInSEL.prevInSEL=t),t.prevInSEL=e.prevInSEL,null!=t.prevInSEL&&(t.prevInSEL.nextInSEL=t),e.nextInSEL=i,null!=e.nextInSEL&&(e.nextInSEL.prevInSEL=e),e.prevInSEL=n,null!=e.prevInSEL&&(e.prevInSEL.nextInSEL=e)),null==t.prevInSEL?this.m_SortedEdges=t:null==e.prevInSEL&&(this.m_SortedEdges=e))},_.Clipper.prototype.AddLocalMaxPoly=function(t,e,i){this.AddOutPt(t,i),t.outIdx==e.outIdx?(t.outIdx=-1,e.outIdx=-1):t.outIdx<e.outIdx?this.AppendPolygon(t,e):this.AppendPolygon(e,t)},_.Clipper.prototype.AddLocalMinPoly=function(t,e,i){var n;e.dx==_.ClipperBase.horizontal||t.dx>e.dx?(this.AddOutPt(t,i),e.outIdx=t.outIdx,t.side=_.EdgeSide.esLeft,e.side=_.EdgeSide.esRight,t=(n=t).prevInAEL==e?e.prevInAEL:n.prevInAEL):(this.AddOutPt(e,i),t.outIdx=e.outIdx,t.side=_.EdgeSide.esRight,e.side=_.EdgeSide.esLeft,t=(n=e).prevInAEL==t?t.prevInAEL:n.prevInAEL),null!=t&&0<=t.outIdx&&_.Clipper.TopX(t,i.Y)==_.Clipper.TopX(n,i.Y)&&this.SlopesEqual(n,t,this.m_UseFullRange)&&this.AddJoin(n,t,-1,-1)},_.Clipper.prototype.CreateOutRec=function(){var t=new _.OutRec;return t.idx=-1,t.isHole=!1,t.FirstLeft=null,t.AppendLink=null,t.pts=null,t.bottomPt=null,t},_.Clipper.prototype.AddOutPt=function(t,e){var i,n,o,s=t.side==_.EdgeSide.esLeft;0>t.outIdx?(i=this.CreateOutRec(),this.m_PolyOuts.push(i),i.idx=this.m_PolyOuts.length-1,t.outIdx=i.idx,n=new _.OutPt,i.pts=n,i.bottomPt=n,n.pt=e,n.idx=i.idx,n.next=n,n.prev=n,this.SetHoleState(t,i)):(n=(i=this.m_PolyOuts[t.outIdx]).pts,s&&_.ClipperBase.PointsEqual(e,n.pt)||!s&&_.ClipperBase.PointsEqual(e,n.prev.pt)||((o=new _.OutPt).pt=e,o.idx=i.idx,o.pt.Y==i.bottomPt.pt.Y&&o.pt.X<i.bottomPt.pt.X&&(i.bottomPt=o),o.next=n,o.prev=n.prev,o.prev.next=o,n.prev=o,s&&(i.pts=o)))},_.Clipper.prototype.SwapPoints=function(t,e){var i=t.Value;t.Value=e.Value,e.Value=i},_.Clipper.prototype.GetOverlapSegment=function(t,e,i,n,o,s){return _.Math_Abs_Int64(t.X-e.X)>_.Math_Abs_Int64(t.Y-e.Y)?(t.X>e.X&&(t={Value:t},e={Value:e},this.SwapPoints(t,e),t=t.Value,e=e.Value),i.X>n.X&&(i={Value:i},n={Value:n},this.SwapPoints(i,n),i=i.Value,n=n.Value),o.Value=t.X>i.X?t:i,s.Value=e.X<n.X?e:n,o.Value.X<s.Value.X):(t.Y<e.Y&&(t={Value:t},e={Value:e},this.SwapPoints(t,e),t=t.Value,e=e.Value),i.Y<n.Y&&(i={Value:i},n={Value:n},this.SwapPoints(i,n),i=i.Value,n=n.Value),o.Value=t.Y<i.Y?t:i,s.Value=e.Y>n.Y?e:n,o.Value.Y>s.Value.Y)},_.Clipper.prototype.FindSegment=function(t,e,i){if(null==t.Value)return!1;var n=t.Value,o=new _.IntPoint(e.Value),s=new _.IntPoint(i.Value);do{if(this.SlopesEqual(o,s,t.Value.pt,t.Value.prev.pt,!0)&&this.SlopesEqual(o,s,t.Value.pt,!0)&&this.GetOverlapSegment(o,s,t.Value.pt,t.Value.prev.pt,e,i))return!0;t.Value=t.Value.next}while(t.Value!=n);return!1},_.Clipper.prototype.Pt3IsBetweenPt1AndPt2=function(t,e,i){return!(!_.ClipperBase.PointsEqual(t,i)&&!_.ClipperBase.PointsEqual(e,i))||(t.X!=e.X?t.X<i.X==i.X<e.X:t.Y<i.Y==i.Y<e.Y)},_.Clipper.prototype.InsertPolyPtBetween=function(t,e,i){var n=new _.OutPt;return n.pt=i,e==t.next?(t.next=n,e.prev=n,n.next=e,n.prev=t):(e.next=n,t.prev=n,n.next=t,n.prev=e),n},_.Clipper.prototype.SetHoleState=function(t,e){for(var i=!1,n=t.prevInAEL;null!=n;)0<=n.outIdx&&(i=!i,null==e.FirstLeft&&(e.FirstLeft=this.m_PolyOuts[n.outIdx])),n=n.prevInAEL;i&&(e.isHole=!0)},_.Clipper.prototype.GetDx=function(t,e){return t.Y==e.Y?_.ClipperBase.horizontal:(e.X-t.X)/(e.Y-t.Y)},_.Clipper.prototype.FirstIsBottomPt=function(t,e){for(var i=t.prev;_.ClipperBase.PointsEqual(i.pt,t.pt)&&i!=t;)i=i.prev;var n=_.Math_Abs_Double(this.GetDx(t.pt,i.pt));for(i=t.next;_.ClipperBase.PointsEqual(i.pt,t.pt)&&i!=t;)i=i.next;var o=_.Math_Abs_Double(this.GetDx(t.pt,i.pt));for(i=e.prev;_.ClipperBase.PointsEqual(i.pt,e.pt)&&i!=e;)i=i.prev;var s=_.Math_Abs_Double(this.GetDx(e.pt,i.pt));for(i=e.next;_.ClipperBase.PointsEqual(i.pt,e.pt)&&i!=e;)i=i.next;return i=_.Math_Abs_Double(this.GetDx(e.pt,i.pt)),n>=s&&n>=i||o>=s&&o>=i},_.Clipper.prototype.GetBottomPt=function(t){for(var e=null,i=t.next;i!=t;)i.pt.Y>t.pt.Y?(t=i,e=null):i.pt.Y==t.pt.Y&&i.pt.X<=t.pt.X&&(i.pt.X<t.pt.X?(e=null,t=i):i.next!=t&&i.prev!=t&&(e=i)),i=i.next;if(null!=e)for(;e!=i;)for(this.FirstIsBottomPt(i,e)||(t=e),e=e.next;!_.ClipperBase.PointsEqual(e.pt,t.pt);)e=e.next;return t},_.Clipper.prototype.GetLowermostRec=function(t,e){var i=t.bottomPt,n=e.bottomPt;return i.pt.Y>n.pt.Y?t:i.pt.Y<n.pt.Y?e:i.pt.X<n.pt.X?t:i.pt.X>n.pt.X||i.next==i?e:n.next==n||this.FirstIsBottomPt(i,n)?t:e},_.Clipper.prototype.Param1RightOfParam2=function(t,e){do{if((t=t.FirstLeft)==e)return!0}while(null!=t);return!1},_.Clipper.prototype.AppendPolygon=function(t,e){var i,n=this.m_PolyOuts[t.outIdx],o=this.m_PolyOuts[e.outIdx];i=this.Param1RightOfParam2(n,o)?o:this.Param1RightOfParam2(o,n)?n:this.GetLowermostRec(n,o);var s=n.pts,r=s.prev,l=o.pts,p=l.prev;for(t.side==_.EdgeSide.esLeft?(e.side==_.EdgeSide.esLeft?(this.ReversePolyPtLinks(l),l.next=s,s.prev=l,r.next=p,p.prev=r,n.pts=p):(p.next=s,s.prev=p,l.prev=r,r.next=l,n.pts=l),s=_.EdgeSide.esLeft):(e.side==_.EdgeSide.esRight?(this.ReversePolyPtLinks(l),r.next=p,p.prev=r,l.next=s,s.prev=l):(r.next=l,l.prev=r,s.prev=p,p.next=s),s=_.EdgeSide.esRight),i==o&&(n.bottomPt=o.bottomPt,n.bottomPt.idx=n.idx,o.FirstLeft!=n&&(n.FirstLeft=o.FirstLeft),n.isHole=o.isHole),o.pts=null,o.bottomPt=null,o.AppendLink=n,n=t.outIdx,o=e.outIdx,t.outIdx=-1,e.outIdx=-1,i=this.m_ActiveEdges;null!=i;){if(i.outIdx==o){i.outIdx=n,i.side=s;break}i=i.nextInAEL}for(i=0;i<this.m_Joins.length;++i)this.m_Joins[i].poly1Idx==o&&(this.m_Joins[i].poly1Idx=n),this.m_Joins[i].poly2Idx==o&&(this.m_Joins[i].poly2Idx=n);for(i=0;i<this.m_HorizJoins.length;++i)this.m_HorizJoins[i].savedIdx==o&&(this.m_HorizJoins[i].savedIdx=n)},_.Clipper.prototype.ReversePolyPtLinks=function(t){if(null!=t){var e,i;e=t;do{i=e.next,e.next=e.prev,e=e.prev=i}while(e!=t)}},_.Clipper.SwapSides=function(t,e){var i=t.side;t.side=e.side,e.side=i},_.Clipper.SwapPolyIndexes=function(t,e){var i=t.outIdx;t.outIdx=e.outIdx,e.outIdx=i},_.Clipper.prototype.DoEdge1=function(t,e,i){this.AddOutPt(t,i),_.Clipper.SwapSides(t,e),_.Clipper.SwapPolyIndexes(t,e)},_.Clipper.prototype.DoEdge2=function(t,e,i){this.AddOutPt(e,i),_.Clipper.SwapSides(t,e),_.Clipper.SwapPolyIndexes(t,e)},_.Clipper.prototype.DoBothEdges=function(t,e,i){this.AddOutPt(t,i),this.AddOutPt(e,i),_.Clipper.SwapSides(t,e),_.Clipper.SwapPolyIndexes(t,e)},_.Clipper.prototype.IntersectEdges=function(t,e,i,n){var o=0==(_.Protects.ipLeft&n)&&null==t.nextInLML&&t.xtop==i.X&&t.ytop==i.Y;n=0==(_.Protects.ipRight&n)&&null==e.nextInLML&&e.xtop==i.X&&e.ytop==i.Y;var s,r,l,p=0<=t.outIdx,h=0<=e.outIdx;if(t.polyType==e.polyType)if(this.IsEvenOddFillType(t)){var u=t.windCnt;t.windCnt=e.windCnt,e.windCnt=u}else t.windCnt=0==t.windCnt+e.windDelta?-t.windCnt:t.windCnt+e.windDelta,e.windCnt=0==e.windCnt-t.windDelta?-e.windCnt:e.windCnt-t.windDelta;else t.windCnt2=this.IsEvenOddFillType(e)?0==t.windCnt2?1:0:t.windCnt2+e.windDelta,e.windCnt2=this.IsEvenOddFillType(t)?0==e.windCnt2?1:0:e.windCnt2-t.windDelta;switch(t.polyType==_.PolyType.ptSubject?(s=this.m_SubjFillType,l=this.m_ClipFillType):(s=this.m_ClipFillType,l=this.m_SubjFillType),e.polyType==_.PolyType.ptSubject?(r=this.m_SubjFillType,u=this.m_ClipFillType):(r=this.m_ClipFillType,u=this.m_SubjFillType),s){case _.PolyFillType.pftPositive:s=t.windCnt;break;case _.PolyFillType.pftNegative:s=-t.windCnt;break;default:s=_.Math_Abs_Int32(t.windCnt)}switch(r){case _.PolyFillType.pftPositive:r=e.windCnt;break;case _.PolyFillType.pftNegative:r=-e.windCnt;break;default:r=_.Math_Abs_Int32(e.windCnt)}if(p&&h)o||n||0!=s&&1!=s||0!=r&&1!=r||t.polyType!=e.polyType&&this.m_ClipType!=_.ClipType.ctXor?this.AddLocalMaxPoly(t,e,i):this.DoBothEdges(t,e,i);else if(p)(0==r||1==r)&&(this.m_ClipType!=_.ClipType.ctIntersection||e.polyType==_.PolyType.ptSubject||0!=e.windCnt2)&&this.DoEdge1(t,e,i);else if(h)(0==s||1==s)&&(this.m_ClipType!=_.ClipType.ctIntersection||t.polyType==_.PolyType.ptSubject||0!=t.windCnt2)&&this.DoEdge2(t,e,i);else if(!(0!=s&&1!=s||0!=r&&1!=r||o||n)){switch(l){case _.PolyFillType.pftPositive:p=t.windCnt2;break;case _.PolyFillType.pftNegative:p=-t.windCnt2;break;default:p=_.Math_Abs_Int32(t.windCnt2)}switch(u){case _.PolyFillType.pftPositive:h=e.windCnt2;break;case _.PolyFillType.pftNegative:h=-e.windCnt2;break;default:h=_.Math_Abs_Int32(e.windCnt2)}if(t.polyType!=e.polyType)this.AddLocalMinPoly(t,e,i);else if(1==s&&1==r)switch(this.m_ClipType){case _.ClipType.ctIntersection:0<p&&0<h&&this.AddLocalMinPoly(t,e,i);break;case _.ClipType.ctUnion:0>=p&&0>=h&&this.AddLocalMinPoly(t,e,i);break;case _.ClipType.ctDifference:(t.polyType==_.PolyType.ptClip&&0<p&&0<h||t.polyType==_.PolyType.ptSubject&&0>=p&&0>=h)&&this.AddLocalMinPoly(t,e,i);break;case _.ClipType.ctXor:this.AddLocalMinPoly(t,e,i)}else _.Clipper.SwapSides(t,e)}o!=n&&(o&&0<=t.outIdx||n&&0<=e.outIdx)&&(_.Clipper.SwapSides(t,e),_.Clipper.SwapPolyIndexes(t,e)),o&&this.DeleteFromAEL(t),n&&this.DeleteFromAEL(e)},_.Clipper.prototype.DeleteFromAEL=function(t){var e=t.prevInAEL,i=t.nextInAEL;null==e&&null==i&&t!=this.m_ActiveEdges||(null!=e?e.nextInAEL=i:this.m_ActiveEdges=i,null!=i&&(i.prevInAEL=e),t.nextInAEL=null,t.prevInAEL=null)},_.Clipper.prototype.DeleteFromSEL=function(t){var e=t.prevInSEL,i=t.nextInSEL;null==e&&null==i&&t!=this.m_SortedEdges||(null!=e?e.nextInSEL=i:this.m_SortedEdges=i,null!=i&&(i.prevInSEL=e),t.nextInSEL=null,t.prevInSEL=null)},_.Clipper.prototype.UpdateEdgeIntoAEL=function(t){null==t.Value.nextInLML&&_.Error("UpdateEdgeIntoAEL: invalid call");var e=t.Value.prevInAEL,i=t.Value.nextInAEL;t.Value.nextInLML.outIdx=t.Value.outIdx,null!=e?e.nextInAEL=t.Value.nextInLML:this.m_ActiveEdges=t.Value.nextInLML,null!=i&&(i.prevInAEL=t.Value.nextInLML),t.Value.nextInLML.side=t.Value.side,t.Value.nextInLML.windDelta=t.Value.windDelta,t.Value.nextInLML.windCnt=t.Value.windCnt,t.Value.nextInLML.windCnt2=t.Value.windCnt2,t.Value=t.Value.nextInLML,t.Value.prevInAEL=e,t.Value.nextInAEL=i,t.Value.dx!=_.ClipperBase.horizontal&&this.InsertScanbeam(t.Value.ytop)},_.Clipper.prototype.ProcessHorizontals=function(){for(var t=this.m_SortedEdges;null!=t;)this.DeleteFromSEL(t),this.ProcessHorizontal(t),t=this.m_SortedEdges},_.Clipper.prototype.ProcessHorizontal=function(t){var e,i,n,o;t.xcurr<t.xtop?(i=t.xcurr,n=t.xtop,e=_.Direction.dLeftToRight):(i=t.xtop,n=t.xcurr,e=_.Direction.dRightToLeft),o=null!=t.nextInLML?null:this.GetMaximaPair(t);for(var s=this.GetNextInAEL(t,e);null!=s;){var r=this.GetNextInAEL(s,e);if(null!=o||e==_.Direction.dLeftToRight&&s.xcurr<=n||e==_.Direction.dRightToLeft&&s.xcurr>=i){if(s.xcurr==t.xtop&&null==o){if(this.SlopesEqual(s,t.nextInLML,this.m_UseFullRange)){0<=t.outIdx&&0<=s.outIdx&&this.AddJoin(t.nextInLML,s,t.outIdx,-1);break}if(s.dx<t.nextInLML.dx)break}if(s==o)return e==_.Direction.dLeftToRight?this.IntersectEdges(t,s,new _.IntPoint(s.xcurr,t.ycurr),0):this.IntersectEdges(s,t,new _.IntPoint(s.xcurr,t.ycurr),0),void(0<=o.outIdx&&_.Error("ProcessHorizontal error"));s.dx==_.ClipperBase.horizontal&&this.IsMinima(s),e==_.Direction.dLeftToRight?this.IntersectEdges(t,s,new _.IntPoint(s.xcurr,t.ycurr),this.IsTopHorz(t,s.xcurr)?_.Protects.ipLeft:_.Protects.ipBoth):this.IntersectEdges(s,t,new _.IntPoint(s.xcurr,t.ycurr),this.IsTopHorz(t,s.xcurr)?_.Protects.ipRight:_.Protects.ipBoth),this.SwapPositionsInAEL(t,s)}else if(e==_.Direction.dLeftToRight&&s.xcurr>n&&null==t.nextInSEL||e==_.Direction.dRightToLeft&&s.xcurr<i&&null==t.nextInSEL)break;s=r}null!=t.nextInLML?(0<=t.outIdx&&this.AddOutPt(t,new _.IntPoint(t.xtop,t.ytop)),t={Value:t},this.UpdateEdgeIntoAEL(t)):(0<=t.outIdx&&this.IntersectEdges(t,o,new _.IntPoint(t.xtop,t.ycurr),_.Protects.ipBoth),this.DeleteFromAEL(o),this.DeleteFromAEL(t))},_.Clipper.prototype.IsTopHorz=function(t,e){for(var i=this.m_SortedEdges;null!=i;){if(e>=Math.min(i.xcurr,i.xtop)&&e<=Math.max(i.xcurr,i.xtop))return!1;i=i.nextInSEL}return!0},_.Clipper.prototype.GetNextInAEL=function(t,e){return e==_.Direction.dLeftToRight?t.nextInAEL:t.prevInAEL},_.Clipper.prototype.IsMinima=function(t){return null!=t&&t.prev.nextInLML!=t&&t.next.nextInLML!=t},_.Clipper.prototype.IsMaxima=function(t,e){return null!=t&&t.ytop==e&&null==t.nextInLML},_.Clipper.prototype.IsIntermediate=function(t,e){return t.ytop==e&&null!=t.nextInLML},_.Clipper.prototype.GetMaximaPair=function(t){return this.IsMaxima(t.next,t.ytop)&&t.next.xtop==t.xtop?t.next:t.prev},_.Clipper.prototype.ProcessIntersections=function(t,e){if(null==this.m_ActiveEdges)return!0;try{if(this.BuildIntersectList(t,e),null==this.m_IntersectNodes)return!0;if(!this.FixupIntersections())return!1;this.ProcessIntersectList()}catch(t){this.m_SortedEdges=null,this.DisposeIntersectNodes(),_.Error("ProcessIntersections error")}return!0},_.Clipper.prototype.BuildIntersectList=function(t,e){if(null!=this.m_ActiveEdges){var i=this.m_ActiveEdges;for(i.tmpX=_.Clipper.TopX(i,e),this.m_SortedEdges=i,this.m_SortedEdges.prevInSEL=null,i=i.nextInAEL;null!=i;)i.prevInSEL=i.prevInAEL,i.prevInSEL.nextInSEL=i,i.nextInSEL=null,i.tmpX=_.Clipper.TopX(i,e),i=i.nextInAEL;for(var n=!0;n&&null!=this.m_SortedEdges;){for(n=!1,i=this.m_SortedEdges;null!=i.nextInSEL;){var o,s=i.nextInSEL,r=new _.IntPoint;(o=i.tmpX>s.tmpX)&&(r={Value:r},o=this.IntersectPoint(i,s,r),r=r.Value),o?(r.Y>t&&(r.Y=t,r.X=_.Clipper.TopX(i,r.Y)),this.AddIntersectNode(i,s,r),this.SwapPositionsInSEL(i,s),n=!0):i=s}if(null==i.prevInSEL)break;i.prevInSEL.nextInSEL=null}this.m_SortedEdges=null}},_.Clipper.prototype.FixupIntersections=function(){if(null==this.m_IntersectNodes.next)return!0;this.CopyAELToSEL();for(var t=this.m_IntersectNodes,e=this.m_IntersectNodes.next;null!=e;){var i=t.edge1;if(i.prevInSEL==t.edge2)e=i.prevInSEL;else if(i.nextInSEL==t.edge2)e=i.nextInSEL;else{for(;null!=e&&e.edge1.nextInSEL!=e.edge2&&e.edge1.prevInSEL!=e.edge2;)e=e.next;if(null==e)return!1;this.SwapIntersectNodes(t,e),i=t.edge1,e=t.edge2}this.SwapPositionsInSEL(i,e),e=(t=t.next).next}return this.m_SortedEdges=null,t.edge1.prevInSEL==t.edge2||t.edge1.nextInSEL==t.edge2},_.Clipper.prototype.ProcessIntersectList=function(){for(;null!=this.m_IntersectNodes;){var t=this.m_IntersectNodes.next;this.IntersectEdges(this.m_IntersectNodes.edge1,this.m_IntersectNodes.edge2,this.m_IntersectNodes.pt,_.Protects.ipBoth),this.SwapPositionsInAEL(this.m_IntersectNodes.edge1,this.m_IntersectNodes.edge2),this.m_IntersectNodes=null,this.m_IntersectNodes=t}},c=function(t){return 0>t?Math.ceil(t-.5):Math.round(t)},I=function(t){return 0>t?Math.ceil(t-.5):Math.floor(t+.5)},v=function(t){return 0>t?-Math.round(Math.abs(t)):Math.round(t)},g=function(t){return 0>t?-2147483648>(t-=.5)?Math.ceil(t):0|t:2147483647<(t+=.5)?Math.floor(t):0|t},_.Clipper.Round=L?c:y?v:x?g:I,_.Clipper.TopX=function(t,e){return e==t.ytop?t.xtop:t.xbot+_.Clipper.Round(t.dx*(e-t.ybot))},_.Clipper.prototype.AddIntersectNode=function(t,e,i){var n=new _.IntersectNode;if(n.edge1=t,n.edge2=e,n.pt=i,n.next=null,null==this.m_IntersectNodes)this.m_IntersectNodes=n;else if(this.ProcessParam1BeforeParam2(n,this.m_IntersectNodes))n.next=this.m_IntersectNodes,this.m_IntersectNodes=n;else{for(t=this.m_IntersectNodes;null!=t.next&&this.ProcessParam1BeforeParam2(t.next,n);)t=t.next;n.next=t.next,t.next=n}},_.Clipper.prototype.ProcessParam1BeforeParam2=function(t,e){var i;return t.pt.Y==e.pt.Y?t.edge1==e.edge1||t.edge2==e.edge1?(i=e.pt.X>t.pt.X,0<e.edge1.dx?!i:i):t.edge1==e.edge2||t.edge2==e.edge2?(i=e.pt.X>t.pt.X,0<e.edge2.dx?!i:i):e.pt.X>t.pt.X:t.pt.Y>e.pt.Y},_.Clipper.prototype.SwapIntersectNodes=function(t,e){var i=t.edge1,n=t.edge2,o=t.pt;t.edge1=e.edge1,t.edge2=e.edge2,t.pt=e.pt,e.edge1=i,e.edge2=n,e.pt=o},_.Clipper.prototype.IntersectPoint=function(t,e,i){var n,o;if(this.SlopesEqual(t,e,this.m_UseFullRange))return!1;if(0==t.dx)i.Value.X=t.xbot,e.dx==_.ClipperBase.horizontal?i.Value.Y=e.ybot:(o=e.ybot-e.xbot/e.dx,i.Value.Y=_.Clipper.Round(i.Value.X/e.dx+o));else if(0==e.dx)i.Value.X=e.xbot,t.dx==_.ClipperBase.horizontal?i.Value.Y=t.ybot:(n=t.ybot-t.xbot/t.dx,i.Value.Y=_.Clipper.Round(i.Value.X/t.dx+n));else{n=t.xbot-t.ybot*t.dx;var s=((o=e.xbot-e.ybot*e.dx)-n)/(t.dx-e.dx);i.Value.Y=_.Clipper.Round(s),i.Value.X=_.Math_Abs_Double(t.dx)<_.Math_Abs_Double(e.dx)?_.Clipper.Round(t.dx*s+n):_.Clipper.Round(e.dx*s+o)}return!(i.Value.Y<t.ytop||i.Value.Y<e.ytop)||(t.ytop>e.ytop?(i.Value.X=t.xtop,i.Value.Y=t.ytop,_.Clipper.TopX(e,t.ytop)<t.xtop):(i.Value.X=e.xtop,i.Value.Y=e.ytop,_.Clipper.TopX(t,e.ytop)>e.xtop))},_.Clipper.prototype.DisposeIntersectNodes=function(){for(;null!=this.m_IntersectNodes;){var t=this.m_IntersectNodes.next;this.m_IntersectNodes=null,this.m_IntersectNodes=t}},_.Clipper.prototype.ProcessEdgesAtTopOfScanbeam=function(t){for(var e,i=this.m_ActiveEdges;null!=i;)if(this.IsMaxima(i,t)&&this.GetMaximaPair(i).dx!=_.ClipperBase.horizontal)e=i.prevInAEL,this.DoMaxima(i,t),i=null==e?this.m_ActiveEdges:e.nextInAEL;else{if(this.IsIntermediate(i,t)&&i.nextInLML.dx==_.ClipperBase.horizontal){if(0<=i.outIdx){for(this.AddOutPt(i,new _.IntPoint(i.xtop,i.ytop)),e=0;e<this.m_HorizJoins.length;++e){var n=new _.IntPoint,o=new _.IntPoint,s=this.m_HorizJoins[e];n={Value:n},o={Value:o};this.GetOverlapSegment(new _.IntPoint(s.edge.xbot,s.edge.ybot),new _.IntPoint(s.edge.xtop,s.edge.ytop),new _.IntPoint(i.nextInLML.xbot,i.nextInLML.ybot),new _.IntPoint(i.nextInLML.xtop,i.nextInLML.ytop),n,o)&&this.AddJoin(s.edge,i.nextInLML,s.savedIdx,i.outIdx)}this.AddHorzJoin(i.nextInLML,i.outIdx)}i={Value:i},this.UpdateEdgeIntoAEL(i),i=i.Value,this.AddEdgeToSEL(i)}else i.xcurr=_.Clipper.TopX(i,t),i.ycurr=t;i=i.nextInAEL}for(this.ProcessHorizontals(),i=this.m_ActiveEdges;null!=i;)this.IsIntermediate(i,t)&&(0<=i.outIdx&&this.AddOutPt(i,new _.IntPoint(i.xtop,i.ytop)),i={Value:i},this.UpdateEdgeIntoAEL(i),e=(i=i.Value).prevInAEL,n=i.nextInAEL,null!=e&&e.xcurr==i.xbot&&e.ycurr==i.ybot&&0<=i.outIdx&&0<=e.outIdx&&e.ycurr>e.ytop&&this.SlopesEqual(i,e,this.m_UseFullRange)?(this.AddOutPt(e,new _.IntPoint(i.xbot,i.ybot)),this.AddJoin(i,e,-1,-1)):null!=n&&n.xcurr==i.xbot&&n.ycurr==i.ybot&&0<=i.outIdx&&0<=n.outIdx&&n.ycurr>n.ytop&&this.SlopesEqual(i,n,this.m_UseFullRange)&&(this.AddOutPt(n,new _.IntPoint(i.xbot,i.ybot)),this.AddJoin(i,n,-1,-1))),i=i.nextInAEL},_.Clipper.prototype.DoMaxima=function(t,e){for(var i=this.GetMaximaPair(t),n=t.xtop,o=t.nextInAEL;o!=i;)null==o&&_.Error("DoMaxima error"),this.IntersectEdges(t,o,new _.IntPoint(n,e),_.Protects.ipBoth),o=o.nextInAEL;0>t.outIdx&&0>i.outIdx?(this.DeleteFromAEL(t),this.DeleteFromAEL(i)):0<=t.outIdx&&0<=i.outIdx?this.IntersectEdges(t,i,new _.IntPoint(n,e),_.Protects.ipNone):_.Error("DoMaxima error")},_.Clipper.ReversePolygons=function(t){for(var e=t.length,i=0;i<e;i++)t[i]instanceof Array&&t[i].reverse()},_.Clipper.Orientation=function(t){return 0<=this.Area(t)},_.Clipper.prototype.PointCount=function(t){if(null==t)return 0;var e=0,i=t;do{e++,i=i.next}while(i!=t);return e},_.Clipper.prototype.BuildResult=function(t){_.Clear(t);for(var e,i=this.m_PolyOuts.length,n=0;n<i;n++)if(null!=(e=this.m_PolyOuts[n]).pts){e=e.pts;var o=this.PointCount(e);if(!(3>o)){for(var s=new _.Polygon(o),r=0;r<o;r++)s.push(e.pt),e=e.prev;t.push(s)}}},_.Clipper.prototype.BuildResultEx=function(t){_.Clear(t);for(var e=0;e<this.m_PolyOuts.length;){if(null==(i=this.m_PolyOuts[e++]).pts)break;var i,n=i.pts;if(!(3>(i=this.PointCount(n)))){var o=new _.ExPolygon;o.outer=new _.Polygon,o.holes=new _.Polygons;for(var s=0;s<i;s++)o.outer.push(n.pt),n=n.prev;for(;e<this.m_PolyOuts.length&&(null!=(i=this.m_PolyOuts[e]).pts&&i.isHole);){s=new _.Polygon,n=i.pts;do{s.push(n.pt),n=n.prev}while(n!=i.pts);o.holes.push(s),e++}t.push(o)}}},_.Clipper.prototype.FixupOutPolygon=function(t){for(var e=null,i=t.pts=t.bottomPt;;){if(i.prev==i||i.prev==i.next)return this.DisposeOutPts(i),t.pts=null,void(t.bottomPt=null);if(_.ClipperBase.PointsEqual(i.pt,i.next.pt)||this.SlopesEqual(i.prev.pt,i.pt,i.next.pt,this.m_UseFullRange))e=null,i==t.bottomPt&&(t.bottomPt=null),i.prev.next=i.next,i=i.next.prev=i.prev;else{if(i==e)break;null==e&&(e=i),i=i.next}}null==t.bottomPt&&(t.bottomPt=this.GetBottomPt(i),t.bottomPt.idx=t.idx,t.pts=t.bottomPt)},_.Clipper.prototype.JoinPoints=function(t,e,i){e.Value=null,i.Value=null;var n=this.m_PolyOuts[t.poly1Idx],o=this.m_PolyOuts[t.poly2Idx];if(null==n||null==o)return!1;var s=n.pts,r=o.pts,l=t.pt2a,p=t.pt2b,h=t.pt1a;t=t.pt1b;s={Value:s},l={Value:l},p={Value:p};var u=this.FindSegment(s,l,p);s=s.Value,l=l.Value,p=p.Value;if(!u)return!1;if(n==o){if(r={Value:r=s.next},h={Value:h},t={Value:t},n=this.FindSegment(r,h,t),r=r.Value,h=h.Value,t=t.Value,!n||r==s)return!1}else if(r={Value:r},h={Value:h},t={Value:t},n=this.FindSegment(r,h,t),r=r.Value,h=h.Value,t=t.Value,!n)return!1;return l={Value:l},p={Value:p},h=this.GetOverlapSegment(l.Value,p.Value,h,t,l,p),l=l.Value,p=p.Value,!!h&&(h=s.prev,e.Value=_.ClipperBase.PointsEqual(s.pt,l)?s:_.ClipperBase.PointsEqual(h.pt,l)?h:this.InsertPolyPtBetween(s,h,l),i.Value=_.ClipperBase.PointsEqual(s.pt,p)?s:_.ClipperBase.PointsEqual(h.pt,p)?h:e.Value==s||e.Value==h?this.InsertPolyPtBetween(s,h,p):this.Pt3IsBetweenPt1AndPt2(s.pt,e.Value.pt,p)?this.InsertPolyPtBetween(s,e.Value,p):this.InsertPolyPtBetween(e.Value,h,p),h=r.prev,s=_.ClipperBase.PointsEqual(r.pt,l)?r:_.ClipperBase.PointsEqual(h.pt,l)?h:this.InsertPolyPtBetween(r,h,l),r=_.ClipperBase.PointsEqual(r.pt,p)?r:_.ClipperBase.PointsEqual(h.pt,p)?h:s==r||s==h?this.InsertPolyPtBetween(r,h,p):this.Pt3IsBetweenPt1AndPt2(r.pt,s.pt,p)?this.InsertPolyPtBetween(r,s,p):this.InsertPolyPtBetween(s,h,p),e.Value.next==i.Value&&s.prev==r?(e.Value.next=s,s.prev=e.Value,i.Value.prev=r,r.next=i.Value,!0):e.Value.prev==i.Value&&s.next==r&&(e.Value.prev=s,s.next=e.Value,i.Value.next=r,r.prev=i.Value,!0))},_.Clipper.prototype.FixupJoinRecs=function(t,e,i){for(;i<this.m_Joins.length;i++){var n=this.m_Joins[i];n.poly1Idx==t.poly1Idx&&this.PointIsVertex(n.pt1a,e)&&(n.poly1Idx=t.poly2Idx),n.poly2Idx==t.poly1Idx&&this.PointIsVertex(n.pt2a,e)&&(n.poly2Idx=t.poly2Idx)}},_.Clipper.prototype.JoinCommonEdges=function(){for(var t,e,i=0;i<this.m_Joins.length;i++){var n,o;t=this.m_Joins[i],n={Value:n},o={Value:o};var s=this.JoinPoints(t,n,o);if(n=n.Value,o=o.Value,s){s=this.m_PolyOuts[t.poly1Idx];var r=this.m_PolyOuts[t.poly2Idx];if(s==r){if(s.pts=this.GetBottomPt(n),s.bottomPt=s.pts,s.bottomPt.idx=s.idx,r=this.CreateOutRec(),this.m_PolyOuts.push(r),r.idx=this.m_PolyOuts.length-1,t.poly2Idx=r.idx,r.pts=this.GetBottomPt(o),r.bottomPt=r.pts,r.bottomPt.idx=r.idx,this.PointInPolygon(r.pts.pt,s.pts,this.m_UseFullRange))r.isHole=!s.isHole,r.FirstLeft=s,this.FixupJoinRecs(t,o,i+1),this.FixupOutPolygon(s),this.FixupOutPolygon(r),(r.isHole^this.m_ReverseOutput)==0<this.Area(r,this.m_UseFullRange)&&this.ReversePolyPtLinks(r.pts);else if(this.PointInPolygon(s.pts.pt,r.pts,this.m_UseFullRange)){if(r.isHole=s.isHole,s.isHole=!r.isHole,r.FirstLeft=s.FirstLeft,s.FirstLeft=r,this.FixupJoinRecs(t,o,i+1),this.FixupOutPolygon(s),this.FixupOutPolygon(r),(s.isHole^this.m_ReverseOutput)==0<this.Area(s,this.m_UseFullRange)&&this.ReversePolyPtLinks(s.pts),this.m_UsingExPolygons&&s.isHole)for(t=0;t<this.m_PolyOuts.length;++t)(e=this.m_PolyOuts[t]).isHole&&null!=e.bottomPt&&e.FirstLeft==s&&(e.FirstLeft=r)}else if(r.isHole=s.isHole,r.FirstLeft=s.FirstLeft,this.FixupJoinRecs(t,o,i+1),this.FixupOutPolygon(s),this.FixupOutPolygon(r),this.m_UsingExPolygons&&null!=r.pts)for(t=0;t<this.m_PolyOuts.length;++t)(e=this.m_PolyOuts[t]).isHole&&null!=e.bottomPt&&e.FirstLeft==s&&this.PointInPolygon(e.bottomPt.pt,r.pts,this.m_UseFullRange)&&(e.FirstLeft=r)}else{if(this.m_UsingExPolygons)for(t=0;t<this.m_PolyOuts.length;++t)this.m_PolyOuts[t].isHole&&null!=this.m_PolyOuts[t].bottomPt&&this.m_PolyOuts[t].FirstLeft==r&&(this.m_PolyOuts[t].FirstLeft=s);this.FixupOutPolygon(s),null!=s.pts&&(s.isHole=0>this.Area(s,this.m_UseFullRange),s.isHole&&null==s.FirstLeft&&(s.FirstLeft=r.FirstLeft)),e=s.idx;var l=r.idx;for(r.pts=null,r.bottomPt=null,r.AppendLink=s,t=i+1;t<this.m_Joins.length;t++)(s=this.m_Joins[t]).poly1Idx==l&&(s.poly1Idx=e),s.poly2Idx==l&&(s.poly2Idx=e)}}}},_.Clipper.FullRangeNeeded=function(t){for(var e=!1,i=0;i<t.length;i++)_.Math_Abs_Int64(t[i].X)>_.ClipperBase.hiRange||_.Math_Abs_Int64(t[i].Y)>_.ClipperBase.hiRange?_.Error("Coordinate exceeds range bounds in FullRangeNeeded()."):(_.Math_Abs_Int64(t[i].X)>_.ClipperBase.loRange||_.Math_Abs_Int64(t[i].Y)>_.ClipperBase.loRange)&&(e=!0);return e},_.Clipper.prototype.Area=_.Clipper.Area=function(){var t,i=arguments;if(1==i.length){var n=i[0],o=n.length-1;if(2>o)return 0;if(_.Clipper.FullRangeNeeded(n)){for(i=new e(n[o].X+n[0].X).multiply(new e(n[0].Y-n[o].Y)),t=1;t<=o;++t)i=i.add(new e(n[t-1].X+n[t].X).multiply(new e(n[t].Y-n[t-1].Y)));return parseFloat(i.toString())/2}for(i=(n[o].X+n[0].X)*(n[0].Y-n[o].Y),t=1;t<=o;++t)i+=(n[t-1].X+n[t].X)*(n[t].Y-n[t-1].Y);return i/2}if(2==i.length){if(null==(n=(t=i[0]).pts))return 0;if(i[1]){i=new e(e.ZERO);do{i=i.add(new e(n.pt.X+n.prev.pt.X).multiply(new e(n.prev.pt.Y-n.pt.Y))),n=n.next}while(n!=t.pts);return parseFloat(i.toString())/2}i=0;do{i+=(n.pt.X+n.prev.pt.X)*(n.prev.pt.Y-n.pt.Y),n=n.next}while(n!=t.pts);return i/2}},_.Clipper.BuildArc=function(t,e,i,n){6>(o=(o=Math.sqrt(_.Math_Abs_Double(n))*_.Math_Abs_Double(i-e))/4)&&(o=6),64<o&&(o=_.MaxSteps);var o=_.Cast_Int32(o),s=new _.Polygon;i=(i-e)/(o-1);for(var r=0;r<o;++r)s.push(new _.IntPoint(t.X+_.Clipper.Round(Math.cos(e)*n),t.Y+_.Clipper.Round(Math.sin(e)*n))),e+=i;return s},_.Clipper.GetUnitNormal=function(t,e){var i=e.X-t.X,n=e.Y-t.Y;if(0==i&&0==n)return new _.Clipper.DoublePoint(0,0);var o=1/Math.sqrt(i*i+n*n);return new _.Clipper.DoublePoint(n*o,-i*o)},_.Clipper.prototype.OffsetPolygons=function(t,e,i,n,o){var s=arguments;return 4==s.length?o=!0:3==s.length?(n=2,o=!0):2==s.length&&(i=_.JoinType.jtSquare,n=2,o=!0),isNaN(e)?_.Error("Delta is not a number"):isNaN(n)&&_.Error("MiterLimit is not a number"),s={},new _.Clipper.PolyOffsetBuilder(t,s,e,i,n,o),s.Value?s.Value:[[]]},_.Clipper.prototype.SimplifyPolygon=function(t,e){var i=new _.Polygons,n=new _.Clipper;return n.AddPolygon(t,_.PolyType.ptSubject)&&n.Execute(_.ClipType.ctUnion,i,e,e),i},_.Clipper.prototype.SimplifyPolygons=function(t,e){var i=new _.Polygons,n=new _.Clipper;return n.AddPolygons(t,_.PolyType.ptSubject)&&n.Execute(_.ClipType.ctUnion,i,e,e),i},y=_.Clipper,x=_.ClipperBase,void 0===Object.getOwnPropertyNames)for(S in x.prototype)void 0!==y.prototype[S]&&y.prototype[S]!=Object.prototype[S]||(y.prototype[S]=x.prototype[S]);else for(L=Object.getOwnPropertyNames(x.prototype),c=0;c<L.length;c++)void 0===Object.getOwnPropertyDescriptor(y.prototype,L[c])&&Object.defineProperty(y.prototype,L[c],Object.getOwnPropertyDescriptor(x.prototype,L[c]));for(S in x)void 0===y[S]&&(y[S]=x[S]);y.$baseCtor=x,_.Clipper.DoublePoint=function(t,e){this.X=t,this.Y=e},_.Clipper.PolyOffsetBuilder=function(t,e,i,n,o,s){if(this.normals=this.currentPoly=this.pts=null,this.m_k=this.m_j=this.m_i=this.m_R=this.delta=0,this.botPt=null,0==i)e.Value=t;else{if(this.pts=t,this.delta=i,s){for(var r=this.pts.length,l=0;l<r&&0==this.pts[l].length;)l++;if(l==r)return;for(this.botPt=this.pts[l][0],s=l;s<r;++s)for(this.UpdateBotPt(this.pts[s][0])&&(l=s),t=this.pts[s].length-1;0<t;t--)_.ClipperBase.PointsEqual(this.pts[s][t],this.pts[s][t-1])?this.pts[s].splice(t,1):this.UpdateBotPt(this.pts[s][t])&&(l=s);_.Clipper.Orientation(this.pts[l])||_.Clipper.ReversePolygons(this.pts)}for(1>=o&&(o=1),s=2/(o*o),this.normals=[],e.Value=new _.Polygons,_.Clear(e.Value),this.m_i=0;this.m_i<this.pts.length;this.m_i++)if(1<(r=this.pts[this.m_i].length)&&this.pts[this.m_i][0].X==this.pts[this.m_i][r-1].X&&this.pts[this.m_i][0].Y==this.pts[this.m_i][r-1].Y&&r--,!(0==r||3>r&&0>=i))if(1==r)t=_.Clipper.BuildArc(this.pts[this.m_i][r-1],0,_.PI2,i),e.Value.push(t);else{for(_.Clear(this.normals),t=0;t<r-1;++t)this.normals.push(_.Clipper.GetUnitNormal(this.pts[this.m_i][t],this.pts[this.m_i][t+1]));for(this.normals.push(_.Clipper.GetUnitNormal(this.pts[this.m_i][r-1],this.pts[this.m_i][0])),this.currentPoly=new _.Polygon,this.m_k=r-1,this.m_j=0;this.m_j<r;++this.m_j){switch(n){case _.JoinType.jtMiter:this.m_R=this.normals[this.m_j].X*this.normals[this.m_k].X+this.normals[this.m_j].Y*this.normals[this.m_k].Y+1,this.m_R>=s?this.DoMiter():this.DoSquare(o);break;case _.JoinType.jtRound:this.DoRound();break;case _.JoinType.jtSquare:this.DoSquare(1)}this.m_k=this.m_j}e.Value.push(this.currentPoly)}if((n=new _.Clipper).AddPolygons(e.Value,_.PolyType.ptSubject),0<i)n.Execute(_.ClipType.ctUnion,e.Value,_.PolyFillType.pftPositive,_.PolyFillType.pftPositive);else if(i=n.GetBounds(),(o=new _.Polygon).push(new _.IntPoint(i.left-10,i.bottom+10)),o.push(new _.IntPoint(i.right+10,i.bottom+10)),o.push(new _.IntPoint(i.right+10,i.top-10)),o.push(new _.IntPoint(i.left-10,i.top-10)),n.AddPolygon(o,_.PolyType.ptSubject),n.Execute(_.ClipType.ctUnion,e.Value,_.PolyFillType.pftNegative,_.PolyFillType.pftNegative),0<e.Value.length)for(e.Value.splice(0,1),s=0;s<e.Value.length;s++)e.Value[s].reverse()}},_.Clipper.PolyOffsetBuilder.prototype.UpdateBotPt=function(t){return(t.Y>this.botPt.Y||t.Y==this.botPt.Y&&t.X<this.botPt.X)&&(this.botPt=t,!0)},_.Clipper.PolyOffsetBuilder.prototype.AddPoint=function(t){this.currentPoly.push(t)},_.Clipper.PolyOffsetBuilder.prototype.DoSquare=function(t){var e=new _.IntPoint(_.Cast_Int64(_.Clipper.Round(this.pts[this.m_i][this.m_j].X+this.normals[this.m_k].X*this.delta)),_.Cast_Int64(_.Clipper.Round(this.pts[this.m_i][this.m_j].Y+this.normals[this.m_k].Y*this.delta))),i=new _.IntPoint(_.Cast_Int64(_.Clipper.Round(this.pts[this.m_i][this.m_j].X+this.normals[this.m_j].X*this.delta)),_.Cast_Int64(_.Clipper.Round(this.pts[this.m_i][this.m_j].Y+this.normals[this.m_j].Y*this.delta)));if(0<=(this.normals[this.m_k].X*this.normals[this.m_j].Y-this.normals[this.m_j].X*this.normals[this.m_k].Y)*this.delta){var n=Math.atan2(this.normals[this.m_k].Y,this.normals[this.m_k].X),o=Math.atan2(-this.normals[this.m_j].Y,-this.normals[this.m_j].X);(n=Math.abs(o-n))>_.PI&&(n=_.PI2-n),t=Math.tan((_.PI-n)/4)*Math.abs(this.delta*t),e=new _.IntPoint(_.Cast_Int64(e.X-this.normals[this.m_k].Y*t),_.Cast_Int64(e.Y+this.normals[this.m_k].X*t)),this.AddPoint(e),i=new _.IntPoint(_.Cast_Int64(i.X+this.normals[this.m_j].Y*t),_.Cast_Int64(i.Y-this.normals[this.m_j].X*t))}else this.AddPoint(e),this.AddPoint(this.pts[this.m_i][this.m_j]);this.AddPoint(i)},_.Clipper.PolyOffsetBuilder.prototype.DoMiter=function(){if(0<=(this.normals[this.m_k].X*this.normals[this.m_j].Y-this.normals[this.m_j].X*this.normals[this.m_k].Y)*this.delta){var t=this.delta/this.m_R;this.AddPoint(new _.IntPoint(_.Cast_Int64(_.Clipper.Round(this.pts[this.m_i][this.m_j].X+(this.normals[this.m_k].X+this.normals[this.m_j].X)*t)),_.Cast_Int64(_.Clipper.Round(this.pts[this.m_i][this.m_j].Y+(this.normals[this.m_k].Y+this.normals[this.m_j].Y)*t))))}else{t=new _.IntPoint(_.Cast_Int64(_.Clipper.Round(this.pts[this.m_i][this.m_j].X+this.normals[this.m_k].X*this.delta)),_.Cast_Int64(_.Clipper.Round(this.pts[this.m_i][this.m_j].Y+this.normals[this.m_k].Y*this.delta)));var e=new _.IntPoint(_.Cast_Int64(_.Clipper.Round(this.pts[this.m_i][this.m_j].X+this.normals[this.m_j].X*this.delta)),_.Cast_Int64(_.Clipper.Round(this.pts[this.m_i][this.m_j].Y+this.normals[this.m_j].Y*this.delta)));this.AddPoint(t),this.AddPoint(this.pts[this.m_i][this.m_j]),this.AddPoint(e)}},_.Clipper.PolyOffsetBuilder.prototype.DoRound=function(){var t=new _.IntPoint(_.Clipper.Round(this.pts[this.m_i][this.m_j].X+this.normals[this.m_k].X*this.delta),_.Clipper.Round(this.pts[this.m_i][this.m_j].Y+this.normals[this.m_k].Y*this.delta)),e=new _.IntPoint(_.Clipper.Round(this.pts[this.m_i][this.m_j].X+this.normals[this.m_j].X*this.delta),_.Clipper.Round(this.pts[this.m_i][this.m_j].Y+this.normals[this.m_j].Y*this.delta));if(this.AddPoint(t),0<=(this.normals[this.m_k].X*this.normals[this.m_j].Y-this.normals[this.m_j].X*this.normals[this.m_k].Y)*this.delta){if(.985>this.normals[this.m_j].X*this.normals[this.m_k].X+this.normals[this.m_j].Y*this.normals[this.m_k].Y){t=Math.atan2(this.normals[this.m_k].Y,this.normals[this.m_k].X);var i=Math.atan2(this.normals[this.m_j].Y,this.normals[this.m_j].X);for(0<this.delta&&i<t?i+=_.PI2:0>this.delta&&i>t&&(i-=_.PI2),t=_.Clipper.BuildArc(this.pts[this.m_i][this.m_j],t,i,this.delta),i=0;i<t.length;i++)this.AddPoint(t[i])}}else this.AddPoint(this.pts[this.m_i][this.m_j]);this.AddPoint(e)},_.Error=function(t){try{throw Error(t)}catch(t){alert(t.message)}},_.Clone=function(t){if(!(t instanceof Array)||0==t.length)return[];if(1==t.length&&0==t[0].length)return[[]];var e=t[0]instanceof Array;e||(t=[t]);var i,n,o,s,r=t.length,l=[];for(n=0;n<r;n++){for(i=t[n].length,s=[],o=0;o<i;o++)s.push({X:t[n][o].X,Y:t[n][o].Y});l.push(s)}return e||(l=l[0]),l},_.Clean=function(t,e){if(!(t instanceof Array))return[];var i=t[0]instanceof Array;if(t=_.Clone(t),"number"!=typeof e||null===e)return _.Error("Delta is not a number in Clean()."),t;if(0==t.length||1==t.length&&0==t[0].length||0>e)return t;i||(t=[t]);for(var n,o,s,r,l,p,h,u=t.length,a=[],d=0;d<u;d++)if(0!=(n=(o=t[d]).length))if(3>n)s=o,a.push(s);else{for(s=o,r=e*e,l=o[0],h=p=1;h<n;h++)(o[h].X-l.X)*(o[h].X-l.X)+(o[h].Y-l.Y)*(o[h].Y-l.Y)<=r||(s[p]=o[h],l=o[h],p++);l=o[p-1],(o[0].X-l.X)*(o[0].X-l.X)+(o[0].Y-l.Y)*(o[0].Y-l.Y)<=r&&p--,p<n&&s.splice(p,n-p),s.length&&a.push(s)}return!i&&a.length?a=a[0]:i||0!=a.length?i&&0==a.length&&(a=[[]]):a=[],a},_.Lighten=function(t,e){if(!(t instanceof Array))return[];if("number"!=typeof e||null===e)return _.Error("Tolerance is not a number in Lighten()."),_.Clone(t);if(0===t.length||1==t.length&&0===t[0].length||0>e)return _.Clone(t);t[0]instanceof Array||(t=[t]);var i,n,o,s,r,l,p,h,u,a,d,f,m,c=t.length,y=[];for(i=0;i<c;i++){for(o=t[i],s=0;1e6>s;s++){for(r=[],o[(l=o.length)-1].X!=o[0].X||o[l-1].Y!=o[0].Y?(f=1,o.push({X:o[0].X,Y:o[0].Y}),l=o.length):f=0,d=[],n=0;n<l-2;n++)p=o[n],u=o[n+1],m=(h=o[n+2]).X-p.X,h=h.Y-p.Y,a=0,0===m&&0===h||(a=Math.sqrt(m*m+h*h),a=Math.abs((u.X-p.X)*h-(u.Y-p.Y)*m)/a),a<=e&&(d[n+1]=1,n++);for(r.push({X:o[0].X,Y:o[0].Y}),n=1;n<l-1;n++)d[n]||r.push({X:o[n].X,Y:o[n].Y});if(r.push({X:o[l-1].X,Y:o[l-1].Y}),f&&o.pop(),!d.length)break;o=r}r[(l=r.length)-1].X==r[0].X&&r[l-1].Y==r[0].Y&&r.pop(),2<r.length&&y.push(r)}return!t[0]instanceof Array&&(y=y[0]),void 0===y&&(y=[[]]),y},t.ClipperLib=_}(window);
                var swf_geom = class extends swf_class_utils{
                    /*SWF_GEOM** Geometry Manipulator
                        Constructor
                            source : _XYs_array_ Geometry of source shape
                            *source_pivot : _XY_Array_ Coordinate of pivot point of source shape
                            *target : _XY_Array_ GEometry of target shape
                            *target_pivot : _XY_Array_ Coordinate of pivot point of target shape
                            *affine : _affine_matrix_ calculated affine between source and target :default *AUTO CALC*
                            *buuffer : _bool_ methods result will be saved to target :default false
                            *save : _bool_ methods result will be saved to target and become new source shape :default false
                        Properties
                            source_bounds : _Object_ {tl,tc,tr,mr,br,bc,bl,ml,c}
                            target_bounds : _Object_ {tl,tc,tr,mr,br,bc,bl,ml,c}
                            rotation : _Number_ angle of rotation
                            width : _Number_ width of geometry
                            height : _Number_ height of geometry
                            area : _Number_ area of geometry
                            length : _Number_ total length of geometry
                        Methods
                            rotate_shape(*{shape,angle,*pivot,*buffer,*save} : default 0)
                                Rotate a shape geometry on pivot point
                                    *shape : [_XYs_array_,_String_name_of_swf_geom_constructor_] Geometry of shape :default contructor.source
                                    angle : _Number_ angle in degree
                                    *pivot : _XY_Array_ Coordinate of pivot point of shape :default *AUTO CALC*
                                    *buuffer : _bool_ methods result will be saved to target :default false
                                    *save : _bool_ methods result will be saved to target and become new source shape :default false
                                    RETURN _XYs_array_
                            transform_shape(*{*shape,*affine,*buffer,*save} : default null)
                                Transform shape geometry from given affine
                                    *shape : [_XYs_array_,_String_name_of_swf_geom_constructor_] Geometry of shape :default contructor.source
                                    *affine : [_affine_matrix_,_String_name_of_swf_geom_constructor_] affine matrix of transformation :default contructor.affine
                                    *buuffer : _bool_ methods result will be saved to target :default false
                                    *save : _bool_ methods result will be saved to target and become new source shape :default false
                                    RETURN _XYs_array_
                            buffer_shape()
                            save_shape()
                                Save target shape to source shape and reset affine
                            recalc_info(*pov)

                        Functions
                            apply_affine(xy,*affine)
                                Transform point by affine matrix
                                xy : _XY_Array_ Coordinate of point to be transformed
                                *affine : [_affine_matrix_,_String_name_of_swf_geom_constructor_] affine matrix of transformation :default contructor.affine
                                RETURN _XY_Array_
                            calc_centroid(xys_array)
                                Calculate centroid of shape
                                xys_array : [_XYs_array_,_String_name_of_swf_geom_constructor_] Geometry of shape
                                RETURN _XY_Array_
                            calc_affine(*source : default null, *target : default null)
                                Calculate affine matrix between source and target
                                *source : [_XYs_array_,_String_name_of_swf_geom_constructor_] Geometry of shape :default contructor.source
                                *target : [_XYs_array_,_String_name_of_swf_geom_constructor_] Geometry of shape :default contructor.target
                                RETURN _affine_matrix_
                            calc_bearing(xys_array)
                                Calculate bearing between points
                                xy_array : _XYs_array_
                                RETURN _Number_ angle of bearing
                            calc_area(xys_array)
                                Calculate area of polygon
                                xy_array : _XYs_array_
                                RETURN _Number_ area of polygon
                            calc_distance(xys)
                                Calculate distance between points
                                xy_array : _XYs_array_
                                RETURN _Number_ area of polygon
                            get_rotation(affine)
                                Get rotation from affine matrix
                            get_shape_bounds({xys,fc})
                                Get shape boundaries
                                xys : _XYs_array_ 
                            get_rotation(affine : default null)
                                Return angle of given affine matrix
                                *affine : [_affine_matrix_,_String_name_of_swf_geom_constructor_] affine matrix of transformation :default contructor.affine
                                RETURN _Number_
                            swap_vertices(*array :default null)
                                Swap index 0->1 ; 1->0 of array
                                *array _XYs_array_ Geometry of shape :default [contructor.source,contructor.target]
                                RETURN _XYs_array_
                            calc_rotated_width(width,height,angle)
                                Calculate ratio of width:height if the box is rotated
                                width : _Number_ Width of the box
                                height : _Number_ Height of the box
                                angle : _Number_ degree of rotation
                                RETURN _Number_
                            calc_rotated_height(width,height,angle)
                                Calculate height if the box is rotated
                                width : _Number_ Width of the box
                                height : _Number_ Height of the box
                                angle : _Number_ degree of rotation
                                RETURN _Number_
                            extrude_point(xy,span)
                                Calculate new boundaries of points
                                xy : _XY_Array_ coordinate of point
                                span : length of new boundaries
                                RETURN _XYs_array_ Boundaries of extruded points
                            deg_to_rad(angle)
                                Convert angle degree to radian
                                angle : _Number_
                            rad_to_deg(rad)
                                Convert n radian to degree angle
                                rad : _Number_
                            point_on_circle(xy,r,deg)
                                Get point coordinate on circle cirmuference
                                xy : _XY_Array_ Coordinate of center of circle
                                r : _Number_ Radius of the circle
                                deg : _Number_ Degree of angle of hypotenus relative to east axis
                            svg_to_points({element,*cx,*cy})
                                element : _DOM_ SVG element which to be converted
                                cx,cy : _Numbers_ Coordinate of starting point
                            is_point_on_line(point,line)
                                point : _XY_Array_ Coordinate of point
                                line : _XYs_Array_ Points of line
                                RETURN _Boolean_
                            calc_intersect_point(lineA,lineB)
                                lineA : _XYs_Array_ Points of lineA
                                lineB : _XYs_Array_ Points of lineB
                                RETURN _XY_Arry_ Coordinate of intersecting point
                            is_point_in_polygon(point,polygon)
                                point : _XY_Array_ Coordinate of point
                                polygon : [_XYs_Array_] Paths of polygon
                                RETURN _Boolean_
                            is_intersect(shapeA,shapeB)
                                shapeA : _GEOMETRY_ of shapeA
                                shapeB : _GEOMETRY_ of shapeB
                                RETURN _Boolean_
                            is_clockwise(xys)
                                xys : _XYs_Array_
                                RETURN _Boolean_
                            clean(xys)
                                xys : _XYs_Array_
                                RETURN _XYs_Array_
                            closest_array(xy,xys)
                                xy : _XY_Array_
                                xys : _XYs_Array_
                                RETURN [_XY_Array_]
                            closest_n(xy,xys,*n)
                                xy : _XY_Array_
                                xys : _XYs_Array_
                                *n : _Number_ index
                                RETURN _XY_Array_
                            closest(xy,xys)
                                xy : _XY_Array_
                                xys : _XYs_Array_
                                RETURN _XY_Array_
                            closest_point(xy,xys,average)
                                xy : _XY_Array_
                                xys : _XYs_Array_
                                *average : true
                                RETURN _XY_Array_
                            is_xy_in_xys(xy,xys)
                                xy : _XY_Array_
                                xys : _XYs_Array_
                                RETURN _Boolean_
                            xy_in_xys(xy,xys)
                                xy : _XY_Array_
                                xys : _XYs_Array_
                                RETURN _Number_ index
                            sort(xys)
                                xys : _XYs_Array_
                                RETURN _XYs_Array_
                            simplify(xys)
                                xys : _XYs_Array_
                                RETURN _XYs_Array_
                            buffer({points,radius,*polygon,*rounded})
                                points : _XYs_Array_
                                radius : _Number_ radius from point
                                *polygon : _Boolean_ flag for polygonal geometric Default:false
                                *rounded : _Boolean_ flag for curved edge of result
                                RETURN _XYs_Array_
                            union(polgonA,polgonB)
                                polygonA,polygonb : _XYs_Array_
                                RETURN _XYs_Array_

                    *******/
                    constructor(params){
                        super(params)
                        if(!(Math.sum)){
                            Math.sum = function(){return [...arguments].reduce((x,i)=>x += i,0)}
                        }
                        if(!(Math.avg) && (Math.sum)){
                            Math.avg = function(){return ([...arguments].length>0?Math.sum(...[...arguments])/[...arguments].length:NaN)}
                        }
                        if(!(Math.closest)){
                            Math.closest = function(arr, target) {
                                return arr.reduce((closest, num) => 
                                    Math.abs(num - target) < Math.abs(closest - target) ? num : closest
                                );
                            }
                        }
                        let thi = this
                        $.each(Object.getOwnPropertyNames(swf_geom),function(index,value){
                            if(!(["length","name","prototype"].includes(value))){
                                thi[value] = swf_geom[value]
                            }
                        })
                        let default_params = {
                            affine:null,
                            source:null,
                            target:null,
                            source_pivot:null,
                            target_pivot:null,
                            buffer:false,
                            save:false,
                        }
                        params = {...default_params,...params}
                        this.rad = (Math.PI / 180)
                        this.deg = (180 / Math.PI)
                        this.rotation = null
                        this.affine = params.affine
                        this.source = params.source
                        this.target = params.target
                        this.source_pivot = params.pivot
                        this.target_pivot = params.pivot
                        this.buffer = params.buffer
                        this.save = params.save
                        if(thi.source!==null){
                            if(thi.target === null){
                                thi.target = [...thi.source]
                                if(thi.affine){
                                    thi.target = thi.transform_shape({shape:thi.source,affine:thi.affine})
                                }
                            }
                            thi.calc_affine(thi.source,thi.target)
                        }
                        thi.recalc_info("source")
                    }
                    recalc_info(pov="target"){
                        let thi = this
                        if(!(thi.source_bounds)){
                            thi.source_bounds = swf_geom.get_shape_bounds({shape:thi.source})
                        }
                        thi.target_bounds = swf_geom.get_shape_bounds({shape:thi.target})
                        thi.rotation = thi.get_rotation("affine")
                        thi.area = thi.calc_area(pov)
                        thi.width = thi[pov+"_bounds"].d[0]
                        thi.height = thi[pov+"_bounds"].d[1]
                    }
                    static is_clockwise(xys){
                        let result = true
                        if(xys.length>2){
                            let polygonal = 0
                            for (var i = 0, j = xys.length - 1; i < xys.length; j = i++) {
                                polygonal += (xys[j][0] * xys[i][1]) - (xys[i][0] * xys[j][1])
                            }
                            polygonal = (polygonal / 2)
                            result = (polygonal<0)
                        }
                        return result
                    }
                    static clean(params){
                        let default_params = {
                            points:null,
                            simplify:true,
                            clockwise:true,
                            sort:true,
                            polygon:true,
                        }
                        params = {...default_params,...params}
                        let xys = params.points
                        if(params.clockwise){
                            if(!(swf_geom.is_clockwise(xys))){
                                xys = [...xys].reverse()
                            }
                        }
                        let n_xys = []
                        let i_xys = []
                        $.each(xys,function(k,v){
                            if(!(i_xys.includes(JSON.stringify(v)))){
                                i_xys.push(JSON.stringify(v))
                                n_xys.push(v)
                            }
                        })
                        let result = [...n_xys]
                        if(params.polygon){
                            let address = i_xys.indexOf(JSON.stringify(swf_geom.closest_point(swf_geom.get_corner({shape:n_xys}).tl,n_xys,false)))
                            if(n_xys.length>3){
                                result = []
                                while(result.length<n_xys.length){
                                    result.push(n_xys[address])
                                    address++
                                    if(address>n_xys.length-1){
                                        address = 0
                                    }
                                }
                            }
                            if(params.simplify && n_xys.length>2){
                                result = swf_geom.simplify(result)
                            }
                            if(params.sort){
                                result = swf_geom.sort(result)
                            }
                        }
                        if(params.simplify && n_xys.length>2){
                            result = swf_geom.simplify(result)
                        }
                        if(params.clockwise){
                            if(!(swf_geom.is_clockwise(result))){
                                result = [...result].reverse()
                            }
                        }
                        return result
                    }
                    static is_xy_in_xys(xy,xys){
                        return xys.map((value)=>{
                            return JSON.stringify([value[0],value[1]])
                        }).includes(JSON.stringify([xy[0],xy[1]]))
                    }
                    static xy_in_xys(xy,xys){
                        return xys.map((value)=>{
                            return JSON.stringify([value[0],value[1]])
                        }).indexOf(JSON.stringify([xy[0],xy[1]]))
                    }
                    static sort(xys){
                        let result = []
                        $.each(xys,function(k,v){
                            let k1 = k
                            let v1 = v
                            let k0 = (k1 - 1)
                            if(k0<0){
                                k0 = xys.length-1
                            }
                            let v0 = xys[k0]
                            let k2 = (k + 1)
                            if(k2>=xys.length){
                                k2 = 0
                            }
                            let v2 = xys[k2]
                            let main_bearing = swf_geom.calc_bearing([v0,v1])
                            let sub_bearing = swf_geom.calc_bearing([v1,v2])
                            let swap_bearing = swf_geom.calc_bearing([v2,v1])
                            if(main_bearing != sub_bearing){
                                if(main_bearing == swap_bearing){
                                    if(!(swf_geom.is_xy_in_xys(v2,result))){
                                        result.push(v2)
                                    }
                                    if(!(swf_geom.is_xy_in_xys(v1,result))){
                                        result.push(v1)
                                    }
                                }else{
                                    if(!(swf_geom.is_xy_in_xys(v1,result))){
                                        result.push(v1)
                                    }
                                }
                            }else{
                                if(!(swf_geom.is_xy_in_xys(v1,result))){
                                    result.push(v1)
                                }
                            }
                        })
                        return result
                    }
                    static simplify(xys){
                        let result = []
                        $.each(xys,function(k,v){
                            let k1 = k
                            let v1 = v
                            let k0 = (k1 - 1)
                            if(k0<0){
                                k0 = xys.length-1
                            }
                            let v0 = xys[k0]
                            let k2 = (k + 1)
                            if(k2>=xys.length){
                                k2 = 0
                            }
                            let v2 = xys[k2]
                            if(swf_geom.calc_bearing([v0,v1]) != swf_geom.calc_bearing([v1,v2])){
                                result.push(v1)
                            }
                        })
                        return result
                    }
                    static closest_array(xy,xys){
                        let c = 0
                        let d_xys = [...xys]
                        let result = new Array(xys.length)
                        while(c<xys.length){
                            let closest = swf_geom.closest(xy,d_xys)
                            $.each(closest,function(k,v){
                                d_xys.splice(swf_geom.xy_in_xys(v,d_xys),1)
                                result[c+k] = v
                                c += k
                            })
                            c++
                        }
                        return result;
                    }
                    static closest_n(xy,xys,n=0){
                        let result = false
                        let closest_array = swf_geom.closest_array(xy,xys)
                        if(closest_array[n]){
                            result = closest_array[n]
                        }
                        return result
                    }
                    static closest(xy,xys){
                        let result = []
                        let d_min = Infinity
                        let tmp_result = {}
                        $.each(xys,function(k,v){
                            let d = swf_geom.calc_distance([xy,v])
                            d = Math.round(d*1000000)
                            if(d<d_min){
                                d_min = d
                            }
                            let n_i = String(d)
                            if(!(tmp_result.hasOwnProperty(n_i))){
                                tmp_result[n_i] = []
                            }
                            tmp_result[n_i].push(v)
                        })
                        if(d_min!=Infinity){
                            result = tmp_result[d_min]
                        }
                        return result
                    }
                    static closest_point(xy,xys,average=true){
                        let result = null
                        let tmp_result = swf_geom.closest(xy,xys)
                        if(tmp_result.length>0){
                            if(average){
                                result = swf_geom.calc_centroid(tmp_result)
                            }else{
                                result = tmp_result[0]
                            }
                        }
                        return result
                    }
                    static buffer(params){
                        let default_params = {
                            points:null,
                            radius:0,
                            polygon:false,
                            rounded:false,
                        }
                        params = {...default_params,...params}
                        let xys = params.points
                        let radius = params.radius
                        let polygon = params.polygon
                        let rounded = params.rounded
                        let result = null
                        let buffered = []
                        let last_tr = null
                        let last_br = null
                        if(polygon){
                            xys = swf_geom.clean({points:xys,simplify:false,sort:false})
                            if(JSON.stringify(xys[xys.length-1]) != JSON.stringify(xys[0])){
                                xys.push(xys[0])
                                xys.push(xys[1])
                            }
                        }else{
                            if(!swf_geom.is_clockwise(xys)){
                                xys = xys.reverse()
                            }
                        }
                        $.each(xys,function(k,v){
                            if(k>0){
                                let k1 = k
                                let v1 = v
                                let k0 = (k1 - 1)
                                if(k0<0){
                                    k0 = xys.length-1
                                }
                                let add = 0
                                if(k==1 || k==xys.length-1){
                                    if(!rounded){
                                        if(!polygon){
                                            add = radius
                                        }
                                    }
                                }
                                let v0 = xys[k0]
                                let bearing = swf_geom.calc_bearing([v0,v1])
                                let distance = swf_geom.calc_distance([v0,v1])
                                let main_pt = v0
                                if(k==1){
                                    if(!rounded){
                                        if(!polygon){
                                            main_pt = swf_geom.point_on_circle(v0,radius,bearing-180)
                                        }
                                    }else{
                                        let cs = []
                                        for(var i = 0;i<32;i++){
                                            cs.push(swf_geom.point_on_circle(v0,radius,(i/32)*360))
                                        }
                                        buffered.push(cs)
                                    }
                                }
                                if(k==xys.length-1){
                                    if(rounded){
                                        let ce = []
                                        for(var i = 0;i<32;i++){
                                            ce.push(swf_geom.point_on_circle(v1,radius,(i/32)*360))
                                        }
                                        buffered.push(ce)
                                    }
                                }
                                let tl = swf_geom.point_on_circle(main_pt,radius,bearing-90)
                                let tr = swf_geom.point_on_circle(tl,distance+add,bearing)
                                let bl = swf_geom.point_on_circle(main_pt,radius,bearing+90)
                                let br = swf_geom.point_on_circle(bl,distance+add,bearing)
                                if(k == xys.length-1){
                                    if(!polygon){
                                        buffered.push([tl,tr,br,bl])
                                    }
                                }else{
                                    buffered.push([tl,tr,br,bl])
                                }
                                let spaced = [...tr]
                                if(k>1){
                                    let kb = (k0 - 1)
                                    let vb = xys[kb]
                                    let cp = (v0[0] - vb[0]) * (v1[1] - v0[1]) - (v0[1] - vb[1]) * (v1[0] - v0[0]);
                                    if(cp != 0){
                                        let n_geom_add = []
                                        if(rounded){
                                            for(var i = 0;i<32;i++){
                                                n_geom_add.push(swf_geom.point_on_circle(v0,radius,(i/32)*360))
                                            }
                                        }else{
                                            let a = [...last_tr]
                                            let b = [...tl]
                                            let nd = (swf_geom.calc_bearing([a,b])-90)
                                            if(cp>0){
                                                a = [...last_br]
                                                b = [...bl]
                                                nd = (swf_geom.calc_bearing([a,b])+90)
                                            }
                                            let b1 = swf_geom.calc_bearing([v0,a])
                                            let b2 = swf_geom.calc_bearing([v0,b])
                                            if(b2<b1){
                                                b2 = 360 + b2
                                            }
                                            let open_deg = ((Math.round(b2*1000)/1000) - (Math.round(b1*1000)/1000)) % 90
                                            if(open_deg==0){
                                                open_deg = 90
                                            }
                                            let nr = Math.sqrt(2 * radius ** 2 - 2 * radius ** 2 * Math.cos((open_deg*Math.PI)/180));
                                            let ncc = swf_geom.calc_centroid([a,b])
                                            let dcc = swf_geom.calc_distance([v0,ncc])
                                            if(nr<dcc){
                                                nr = dcc
                                            }
                                            let nc = swf_geom.point_on_circle(v0,nr,nd)
                                            buffered.push([v0,a,nc,b])
                                        }
                                    }
                                }
                                last_tr = [...tr]
                                last_br = [...br]
                            }
                        })
                        if(buffered.length>2){
                            let parcel_layers = []
                            $.each(buffered,function(k,v){
                                parcel_layers.push(k)
                            })
                            let union_geom = buffered[0]
                            let while_c = 0
                            while(parcel_layers.length>0 && while_c<(buffered.length*2)){
                                while_c++
                                let tobe_delete = []
                                $.each(parcel_layers,function(k,v){
                                    let tmp_union_geom = swf_geom.union(union_geom,buffered[v*1])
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
                            if(union_geom instanceof Array){
                                if(union_geom.length>2){
                                    result = union_geom
                                }
                            }
                        }
                        return result
                    }
                    rotate_shape(params=0) {
                        let thi = this
                        let default_params = {
                            shape:null,
                            angle:null,
                            pivot:null,
                            buffer:thi.buffer,
                            save:thi.save,
                        }
                        if(!isNaN(params*1)){
                            params = {
                                shape:thi,
                                angle:params,
                                pivot:null,
                            }
                        }
                        params = {...default_params,...params}
                        let shape = params.shape
                        let angle = (360 - params.angle)
                        let pivot = params.pivot
                        if(shape === null){
                            shape = thi
                        }
                        if(typeof shape == "string"){
                            if(thi[shape]){
                                shape = thi[shape]
                            }
                        }
                        let [cx,cy] = [0,0]
                        if(pivot===null){
                            [cx,cy] = thi.calc_centroid(shape)
                        }else{
                            [cx,cy] = pivot
                        }
                        let result = []
                        let t = angle * (Math.PI / 180);
                        let cost = Math.cos(t);
                        let sint = Math.sin(t);
                        $.each(shape,function(index,value){
                            let tx = value[0] - cx;
                            let ty = value[1] - cy;
                            let rx = tx * cost - ty * sint;
                            let ry = tx * sint + ty * cost;
                            result.push([rx + cx, ry + cy])
                        })
                        if(params.buffer){
                            thi.buffer_shape(result)
                        }
                        if(params.save){
                            thi.save_shape()
                        }
                        return result;
                    }
                    transform_shape(params=null){
                        let thi = this
                        let default_params = {
                            shape:null,
                            affine:null,
                            buffer:thi.buffer,
                            save:thi.save,
                        }
                        if(JSON.stringify(Object.keys(params)) == JSON.stringify(["a","b","c","d","e","f"])){
                            params = {
                                shape:thi,
                                affine:params
                            }
                        }
                        if(params === null){
                            params = {
                                shape:thi,
                                affine:thi.affine
                            }
                        }
                        params = {...default_params,...params}
                        let shape = params.shape
                        let affine = params.affine
                        if(typeof shape == "string"){
                            if(thi[shape]){
                                shape = thi[shape]
                            }
                        }
                        if(typeof affine == "string"){
                            if(thi[affine]){
                                affine = thi[affine]
                            }
                        }
                        if(shape === null){
                            shape = thi.source
                            affine = thi.affine
                        }else{
                            if(affine === null){
                                affine = thi.affine
                            }
                        }
                        let result = []
                        $.each(shape,function(index,value){
                            result.push(thi.apply_affine({xy:value,affine:affine}))
                        })
                        if(params.buffer){
                            thi.buffer_shape(result)
                        }
                        if(params.save){
                            thi.save_shape()
                        }
                        return result;
                    }
                    buffer_shape(xys){
                        let thi = this
                        thi.target = [...xys]
                        thi.affine = thi.calc_affine("source","target")
                    }
                    save_shape(){
                        let thi = this
                        thi.buffer_shape([...thi.target])
                        thi.source = [...thi.target]
                        thi.affine = thi.calc_affine("source","target")
                        return thi
                    }
                    static apply_affine(params=null) {
                        let thi = this
                        let default_params = {
                            xy:null,
                            matrix:null,
                        }
                        if(params===null){
                            params = {
                                xy:thi,
                                matrix:thi.affine
                            }
                        }
                        params = {...default_params,...params}
                        let xy = params.xy
                        let matrix = params.matrix
                        let default_matrix = {
                            a:0,
                            b:0,
                            c:0,
                            d:0,
                            e:0,
                            f:0,
                        }
                        if(matrix === null){
                            if(thi.affine !== null){
                                matrix = thi.affine
                            }else{
                                matrix = {}
                            }
                        }
                        matrix = {...default_matrix,...matrix}
                        let x = xy[0]
                        let y = xy[1]
                        let newx = matrix.a * x + matrix.b * y + matrix.e;
                        let newy = matrix.c * x + matrix.d * y + matrix.f;
                        let result = [newx, newy]
                        return result;
                    }
                    static calc_centroid(xy_arrays=null){
                        let thi = this
                        if(xy_arrays===null){
                            xy_arrays = thi
                        }
                        if(typeof xy_arrays == "string"){
                            if(thi[xy_arrays]){
                                xy_arrays = thi[xy_arrays]
                            }
                        }
                        let result_0 = 0
                        let result_1 = 0
                        $.each(xy_arrays,function(index,value){
                            result_0 += value[0]
                            result_1 += value[1]
                        })
                        let point_0 = result_0/xy_arrays.length
                        let point_1 = result_1/xy_arrays.length
                        let result = [point_0,point_1]
                        return result;
                    }
                    static calc_bearing(xy_arrays=null){
                        let thi = this
                        if(xy_arrays===null){
                            xy_arrays = thi
                        }
                        if(typeof xy_arrays == "string"){
                            if(thi[xy_arrays]){
                                xy_arrays = thi[xy_arrays]
                            }
                        }
                        let dx = xy_arrays[1][0] - xy_arrays[0][0]
                        let dy = xy_arrays[1][1] - xy_arrays[0][1]
                        let result = ( 90 - swf_geom.rad_to_deg( Math.atan2(dx,dy) ) )
                        result = (360 - result) % 360
                        return result
                    }
                    static calc_affine(source=null,target=null) {
                        let thi = this
                        if(typeof source == "string"){
                            if(thi[source]){
                                source = thi[source]
                            }
                        }
                        if(typeof target == "string"){
                            if(thi[target]){
                                target = thi[target]
                            }
                        }
                        if(source===null){
                            source = thi.source
                        }else{
                            thi.source = source
                            if(target===null){
                                target = thi.target
                            }else{
                                thi.target = target
                            }
                        }
                        thi.source_pivot = thi.calc_centroid(source)
                        thi.target_pivot = thi.calc_centroid(target)
                        let result = {
                            a:0,
                            b:0,
                            c:0,
                            d:0,
                            e:0,
                            f:0,
                        }
                        let [A1, A2, A3] = source;
                        let [B1, B2, B3] = target;

                        let xA = [A1[0], A2[0], A3[0]];
                        let yA = [A1[1], A2[1], A3[1]];
                        let xB = [B1[0], B2[0], B3[0]];
                        let yB = [B1[1], B2[1], B3[1]];

                        let denominator = xA[0] * (yA[1] - yA[2]) + xA[1] * (yA[2] - yA[0]) + xA[2] * (yA[0] - yA[1]);

                        result.a = (xB[0] * (yA[1] - yA[2]) + xB[1] * (yA[2] - yA[0]) + xB[2] * (yA[0] - yA[1])) / denominator;
                        result.b = (xB[0] * (xA[2] - xA[1]) + xB[1] * (xA[0] - xA[2]) + xB[2] * (xA[1] - xA[0])) / denominator;
                        result.e = (xB[0] * (xA[1] * yA[2] - xA[2] * yA[1]) + xB[1] * (xA[2] * yA[0] - xA[0] * yA[2]) + xB[2] * (xA[0] * yA[1] - xA[1] * yA[0])) / denominator;
                        result.c = (yB[0] * (yA[1] - yA[2]) + yB[1] * (yA[2] - yA[0]) + yB[2] * (yA[0] - yA[1])) / denominator;
                        result.d = (yB[0] * (xA[2] - xA[1]) + yB[1] * (xA[0] - xA[2]) + yB[2] * (xA[1] - xA[0])) / denominator;
                        result.f = (yB[0] * (xA[1] * yA[2] - xA[2] * yA[1]) + yB[1] * (xA[2] * yA[0] - xA[0] * yA[2]) + yB[2] * (xA[0] * yA[1] - xA[1] * yA[0])) / denominator;
                        if(thi.affine === null){
                            thi.affine = result
                        }
                        if(thi.rotation === null){
                            thi.rotation = thi.get_rotation("affine")
                        }
                        if((thi.buffer) || (thi.save)){
                            if(thi.buffer || thi.save){
                                if(thi.recalc_info){
                                    thi.affine = result
                                    thi.recalc_info()
                                }
                            }
                        }
                        return result;
                    }
                    static get_rotation(affine=null) {
                        let thi = this
                        if(typeof affine == "string"){
                            if(thi[affine]){
                                affine = thi[affine]
                            }
                        }
                        let t = Math.atan2(affine.c, affine.a);
                        let det = (affine.a * affine.d) - (affine.b * affine.c);
                        let result = t * (180 / Math.PI);
                        result = (result + 360) % 360
                        result = 360 - result
                        return result;
                    }
                    static get_shape_bounds(params=null){
                        let thi = this
                        let default_params = {
                            shape:null,
                            fc:null,
                        }
                        if(params === null){
                            params = {shape:"source"}
                        }
                        params = {...default_params,...params}
                        let shape = params.shape
                        if(typeof shape == "string"){
                            if(thi[shape]){
                                shape = thi[shape]
                            }
                        }
                        let tmp_result = thi.get_corner({
                            shape:shape,
                            modes:["tl","tc","tr","mr","br","bc","bl","ml"],
                            fc:params.fc,
                        })
                        let result = {
                            ...tmp_result,
                            max:[Math.max(...[tmp_result.tl[0],tmp_result.tr[0]]),Math.max(...[tmp_result.tl[1],tmp_result.bl[1]])],
                            min:[Math.min(...[tmp_result.tl[0],tmp_result.tr[0]]),Math.min(...[tmp_result.tl[1],tmp_result.bl[1]])],
                            c:thi.calc_centroid(shape),
                            d:[Math.abs(tmp_result.tr[0]-tmp_result.tl[0]),Math.abs(tmp_result.tl[1]-tmp_result.bl[1])],
                        }
                        return result
                    }
                    static swap_vertices(array=null){
                        let thi = this
                        if(array===null){
                            array = thi
                        }
                        let result = []
                        if(array[0] instanceof Array){
                            $.each(array,function(index,value){
                                result.push(swf_geom.swap_vertices(value))
                            })
                        }else{
                            result = [array[1],array[0]]
                        }
                        return result
                    }
                    static calc_rotated_width(width,height,angle) {
                        angle = (360 - angle) % 360
                        let radians = angle * (Math.PI / 180)
                        let result = Math.abs(width * Math.cos(radians)) + Math.abs(height * Math.sin(radians))
                        return result
                    }
                    static calc_rotated_height(width, height, angle) { 
                        angle = (360 - angle) % 360
                        let radians = angle * (Math.PI / 180)
                        let result = Math.abs(width * Math.sin(radians)) + Math.abs(height * Math.cos(radians))
                        return result
                    }
                    static get_corner(params={}){
                        let default_params = {
                            shape:null,
                            modes:null,
                            fc:null,
                        }
                        params = {...default_params,...params}
                        if(params.fc === null){
                            params.fc = function(xy){return xy}
                        }
                        if(params.modes === null){
                            params.modes = ["tl","tc","tr","mr","br","bc","bl","ml"]
                        }
                        let result = {}
                        let xs = []
                        let ys = []
                        $.each(params.shape,function(k,v){
                            xs.push(v[0])
                            ys.push(v[1])
                        })
                        let tmp_result = {
                            tl:[Math.min(...xs),Math.max(...ys)],
                            tc:[Math.avg(...xs),Math.max(...ys)],
                            tr:[Math.max(...xs),Math.max(...ys)],
                            mr:[Math.max(...xs),Math.avg(...ys)],
                            br:[Math.max(...xs),Math.min(...ys)],
                            bc:[Math.avg(...xs),Math.min(...ys)],
                            bl:[Math.min(...xs),Math.min(...ys)],
                            ml:[Math.min(...xs),Math.avg(...ys)],
                        }
                        if(tmp_result){
                            $.each(params.modes,function(k,v){
                                if(tmp_result.hasOwnProperty(v)){
                                    result[v] = params.fc(tmp_result[v])
                                }
                            })
                        }
                        return result
                    }
                    static calc_area(xys=null){
                        let thi = this
                        if(xys===null){
                            xys = thi.source
                        }
                        if(typeof xys == "string"){
                            if(thi[xys]){
                                xys = thi[xys]
                            }
                        }
                        let area = 0
                        if(xys.length>2){
                            let is_circle = null
                            let is_clipped_circle = null
                            let clipped_degree = null
                            let radius = null
                            let d_angle = null
                            if(xys.length>=32){
                                let cc = null
                                let degrees = []
                                let radiuses = []
                                let distances = []
                                let bb = swf_geom.get_shape_bounds({shape:xys})
                                for(var i = 0;i<3;i++){
                                    let j = Math.floor(Math.random()*(xys.length-1))
                                    distances.push(swf_geom.calc_bearing([bb.c,xys[j]]))
                                }
                                distances = distances.map((d)=>Math.round(d*100))
                                if(Math.avg(...distances) == distances[0]){
                                    cc = bb.c
                                    radius = swf_geom.calc_distance(cc,xys[0])
                                    is_circle = true
                                }
                                if(cc === null){
                                    distances = []
                                    let tmp_cc = null
                                    let tmp_start = null
                                    let tmp_end = null
                                    let dc = 0
                                    let d0 = swf_geom.calc_distance([xys[0],xys[1]])
                                    let d1 = swf_geom.calc_distance([xys[xys.length-1],xys[xys.length-2]])
                                    let d2 = null;
                                    if(d0 > dc){
                                        dc = d0
                                        d2 = swf_geom.calc_distance([xys[1],xys[2]])
                                        if(d2<dc){
                                            tmp_cc = xys[0]
                                            tmp_start = 360 - (swf_geom.calc_bearing([xys[1],tmp_cc]) % 360)
                                            tmp_end = 360 - (swf_geom.calc_bearing([tmp_cc,xys[xys.length-1]]) % 360)
                                        }
                                    }
                                    if(d1 > dc){
                                        dc = d1
                                        d2 = swf_geom.calc_distance([xys[xys.length-2],xys[xys.length-3]])
                                        if(d2<dc){
                                            tmp_cc = xys[xys.length-1]
                                            tmp_start = 360 - (swf_geom.calc_bearing([xys[xys.length-2],tmp_cc]) % 360)
                                            tmp_end = 360 - (swf_geom.calc_bearing([tmp_cc,xys[0]]) % 360)
                                        }
                                    }
                                    if(tmp_cc){
                                        $.each(xys,function(k,v){
                                            if(v!=tmp_cc){
                                                if(is_circle===null){
                                                    is_circle = true
                                                }
                                                let degree = swf_geom.calc_bearing([tmp_cc,v])
                                                degrees.push(degree)
                                                let radius = swf_geom.calc_distance([tmp_cc,v])
                                                radiuses.push(radius)
                                                let n_xy = swf_geom.point_on_circle(tmp_cc,radius,degree)
                                                distances.push(swf_geom.calc_distance([v,n_xy]))
                                            }
                                        })
                                        let dupli_degrees = [...degrees]
                                        dupli_degrees.pop()
                                        degrees.shift()
                                        degrees = degrees.map((v,k)=>{return Math.round((v-dupli_degrees[k])*100)})
                                        degrees = (Math.avg(...degrees) == degrees[0])
                                        radiuses = radiuses.map((v,k)=>{return Math.round(v*100)})
                                        radiuses = (Math.avg(...radiuses) == radiuses[0])
                                        distances = distances.map((v,k)=>{return Math.round(v*100)})
                                        distances = (Math.avg(...distances) == distances[0])
                                        if(degrees && radiuses && distances){
                                            is_circle = true
                                            is_clipped_circle = true
                                            cc = tmp_cc
                                            radius = dc
                                            d_angle = tmp_end - tmp_start
                                            if(d_angle<0){
                                                d_angle = 360 + tmp_end - tmp_start
                                            }
                                        }
                                    }
                                }
                            }
                            if(is_circle && radius){
                                area = Math.PI * Math.pow(radius,2)
                                if(is_clipped_circle){
                                    if(d_angle){
                                        area = (d_angle / 360) * area
                                    }
                                }
                            }else{
                                for (var i = 0, j = xys.length - 1; i < xys.length; j = i++) {
                                    area += (xys[j][0] * xys[i][1]) - (xys[i][0] * xys[j][1])
                                }
                                area = Math.abs(area / 2)
                            }
                        }
                        return area
                    }
                    static calc_distance(xys=null){
                        let thi = this
                        if(xys===null){
                            xys = thi.source
                        }
                        if(typeof xys == "string"){
                            if(thi[xys]){
                                xys = thi[xys]
                            }
                        }
                        let length = 0
                        for (var i = 0; i < xys.length - 1; i++) {
                            var p1 = xys[i]
                            var p2 = xys[i + 1]
                            var segment = Math.sqrt(
                                Math.pow(p2[1] - p1[1], 2) + Math.pow(p2[0] - p1[0], 2)
                            )
                            length += segment
                        }
                        return length
                    }
                    static extrude_point(xy,span){
                        return [
                            [xy[0] - span, xy[1] - span],
                            [xy[0] + span, xy[1] - span],
                            [xy[0] + span, xy[1] + span],
                            [xy[0] - span, xy[1] + span],
                        ]
                    }
                    static deg_to_rad(deg){
                        return (parseFloat(deg)*(Math.PI)) / 180
                    }
                    static rad_to_deg(rad){
                        return (parseFloat(rad) * 180) / Math.PI
                    }
                    static point_on_circle(xy,r,deg){
                        deg = (360 - deg) % 360
                        let rad 														    =	swf_geom.deg_to_rad(deg)
                        let sx 															    =	xy[0] + (Math.cos(rad)*r);
                        let sy 															    =	xy[1] + (Math.sin(rad)*r);
                        return [sx,sy]
                    }
                    static points_to_svg(points,polygon=false){
                        let path = false
                        if(points instanceof Array){
                            if(points.length>0){
                                path = `M${points[0][0]} ${points[0][1]}`;
                                for (let i = 1; i < points.length; i++) {
                                    path += ` L${points[i][0]} ${points[i][1]}`;
                                }
                                if(polygon){
                                    path += " Z"
                                }
                            }
                        }
                        return path;
                    }
                    static svg_to_points(params){
                        function svg_to_path(params){
                            let name = params.name;
                            let attrs = params.attributes;
                            let pathData;
                            function resolvePercentage(value, relative) {
                                return value.slice(-1) === '%' 
                                    ? (parseFloat(value) / 100) * relative 
                                    : parseFloat(value);
                            }
                            function pointsToPath(element){
                                const { points } = element;
                                return (
                                    groupArray(
                                        points
                                            .trim()
                                            .split(" ")
                                            .reduce((acc, point) => {
                                                return [
                                                    ...acc,
                                                    ...point.includes(",") ? point.split(",") : point.trim() ? [point] : [],
                                                ];
                                            }, []),
                                        2
                                    )
                                    .map(([x, y], index) => `${index === 0 ? "M" : "L"}${x} ${y}`)
                                )
                            }
                            function groupArray(arr, size = 2){
                                const result = [];
                                while (arr.length) {
                                    result.push(arr.splice(0, size));
                                }
                                return result;
                            }
                            function convertRectToPath(attrs){
                                const width = +attrs.width;
                                const height = +attrs.height;
                                const x = attrs.x ? +attrs.x : 0;
                                const y = attrs.y ? +attrs.y : 0;

                                let rx = attrs.rx || "auto";
                                let ry = attrs.ry || "auto";

                                if (rx === "auto" && ry === "auto") {
                                    rx = ry = 0;
                                } else if (rx !== "auto" && ry === "auto") {
                                    rx = ry = resolvePercentage(rx, width);
                                } else if (ry !== "auto" && rx === "auto") {
                                    ry = rx = resolvePercentage(ry, height);
                                } else {
                                    rx = resolvePercentage(rx, width);
                                    ry = resolvePercentage(ry, height);
                                }

                                if (rx > width / 2) rx = width / 2;
                                if (ry > height / 2) ry = height / 2;

                                const hasRoundedCorners = rx > 0 && ry > 0;

                                return [
                                    `M${x + rx} ${y}`,
                                    `H${x + width - rx}`,
                                    ...(hasRoundedCorners ? [`A${rx} ${ry} 0 0 1 ${x + width} ${y + ry}`] : []),
                                    `V${y + height - ry}`,
                                    ...(hasRoundedCorners ? [`A${rx} ${ry} 0 0 1 ${x + width - rx} ${y + height}`] : []),
                                    `H${x + rx}`,
                                    ...(hasRoundedCorners ? [`A${rx} ${ry} 0 0 1 ${x} ${y + height - ry}`] : []),
                                    `V${y + ry}`,
                                    ...(hasRoundedCorners ? [`A${rx} ${ry} 0 0 1 ${x + rx} ${y}`] : []),
                                    "z",
                                ];
                            }
                            function convertCircleToPath(attrs){
                                const cx = +attrs.cx;
                                const cy = +attrs.cy;
                                const rx = attrs.rx ? +attrs.rx : +attrs.r;
                                const ry = attrs.ry ? +attrs.ry : +attrs.r;
                                const n = 64
                                let result = []
                                let geom = []
                                for(var i=0;i<n;i++){
                                    let angle = (i/n) * 360
                                    let pta = swf_geom.point_on_circle([cx,cy],rx, angle)
                                    geom.push(pta)
                                    if(result.length==0){
                                        result.push(`M${pta[0]} ${pta[1]}`)
                                    }else{
                                        result.push(`L${pta[0]} ${pta[1]}`)
                                    }
                                }
                                // let result = swf_geom.points_to_svg_path(geom,true)
                                return result
                                // return [
                                //     `M${cx + rx} ${cy}`,
                                //     `A${rx} ${ry} 0 0 1 ${cx} ${cy + ry}`,
                                //     `A${rx} ${ry} 0 0 1 ${cx - rx} ${cy}`,
                                //     `A${rx} ${ry} 0 0 1 ${cx + rx} ${cy}`,
                                //     "z",
                                // ];
                            }
                            function convertLineToPath(attrs){
                                const { x1, y1, x2, y2 } = attrs;
                                return [`M${+x1} ${+y1}`, `L${+x2} ${+y2}`];
                            }

                            if (name === "rect") {
                                pathData = convertRectToPath(attrs);
                            } else if (name === "circle") {
                                // || name === "ellipse"
                                pathData = convertCircleToPath(attrs);
                            } else if (name === "line") {
                                pathData = convertLineToPath(attrs);
                            } else if (name === "polyline") {
                                pathData = pointsToPath(attrs);
                            } else if (name === "polygon") {
                                pathData = [...pointsToPath(attrs),"Z"];
                            } else if (name === "path") {
                                return attrs.d;
                            }
                            return Array.isArray(pathData) ? pathData.join(" ") : "";
                        }
                        function svg_path_to_points(path){
                            const commands = path.match(/[a-zA-Z]|-?\d*\.?\d+(?:e[-+]?\d+)?/g);
                            let points = [];
                            if(commands){
                                let currentPoint = [0, 0];
                                let startPoint = [0, 0];
                                let controlPoint = null;
                                let i = 0;

                                while (i < commands.length) {
                                    const command = commands[i++];
                                    let isRelative = command.toLowerCase() === command;

                                    const getNextPoint = () => {
                                        const x = parseFloat(commands[i++]);
                                        const y = parseFloat(commands[i++]);
                                        return isRelative ? [currentPoint[0] + x, currentPoint[1] + y] : [x, y];
                                    };

                                    switch (command.toUpperCase()) {
                                        case 'M':
                                            currentPoint = getNextPoint();
                                            startPoint = [...currentPoint];
                                            points.push([...currentPoint]);
                                        break;
                                        case 'L':
                                            while (i < commands.length && !isNaN(parseFloat(commands[i]))) {
                                                currentPoint = getNextPoint();
                                                points.push([...currentPoint]);
                                            }
                                        break;
                                        case 'H':
                                            while (i < commands.length && !isNaN(parseFloat(commands[i]))) {
                                                const x = parseFloat(commands[i++]);
                                                currentPoint = isRelative
                                                    ? [currentPoint[0] + x, currentPoint[1]]
                                                    : [x, currentPoint[1]];
                                                points.push([...currentPoint]);
                                            }
                                        break;
                                        case 'V':
                                            while (i < commands.length && !isNaN(parseFloat(commands[i]))) {
                                                const y = parseFloat(commands[i++]);
                                                currentPoint = isRelative
                                                    ? [currentPoint[0], currentPoint[1] + y]
                                                    : [currentPoint[0], y];
                                                points.push([...currentPoint]);
                                            }
                                        break;
                                        case 'C':
                                            while (i < commands.length && !isNaN(parseFloat(commands[i]))) {
                                                const cp1 = getNextPoint();
                                                const cp2 = getNextPoint();
                                                currentPoint = getNextPoint();
                                                controlPoint = cp2;
                                                points.push(cp1, cp2, [...currentPoint]);
                                            }
                                        break;
                                        case 'S':
                                            while (i < commands.length && !isNaN(parseFloat(commands[i]))) {
                                                const cp1 = controlPoint
                                                    ? [2 * currentPoint[0] - controlPoint[0], 2 * currentPoint[1] - controlPoint[1]]
                                                    : currentPoint;
                                                const cp2 = getNextPoint();
                                                currentPoint = getNextPoint();
                                                controlPoint = cp2;
                                                points.push(cp1, cp2, [...currentPoint]);
                                            }
                                        break;
                                        case 'Q':
                                            while (i < commands.length && !isNaN(parseFloat(commands[i]))) {
                                                const cp = getNextPoint();
                                                currentPoint = getNextPoint();
                                                controlPoint = cp;
                                                points.push(cp, [...currentPoint]);
                                            }
                                        break;
                                        case 'T':
                                            while (i < commands.length && !isNaN(parseFloat(commands[i]))) {
                                                const cp = controlPoint
                                                    ? [2 * currentPoint[0] - controlPoint[0], 2 * currentPoint[1] - controlPoint[1]]
                                                    : currentPoint;
                                                currentPoint = getNextPoint();
                                                controlPoint = cp;
                                                points.push(cp, [...currentPoint]);
                                            }
                                        break;
                                        case 'A':
                                            while (i < commands.length && !isNaN(parseFloat(commands[i]))) {
                                                const rx = parseFloat(commands[i++]);
                                                const ry = parseFloat(commands[i++]);
                                                const xAxisRotation = parseFloat(commands[i++]);
                                                const largeArcFlag = parseFloat(commands[i++]);
                                                const sweepFlag = parseFloat(commands[i++]);
                                                currentPoint = getNextPoint();
                                                points.push([...currentPoint]);
                                            }
                                        break;
                                        case 'Z':
                                            currentPoint = [...startPoint];
                                            points.push([...currentPoint]);
                                        break;
                                    }
                                }
                            }
                            return points;
                        }
                        let default_params = {
                            element:null,
                            attributes:null,
                            path_only:false,
                        }
                        params = {...default_params,...params}
                        params.element = $(params.element).get(0)
                        let e = params.element
                        let obj = {
                            name:e.nodeName,
                            attributes:{},
                        }
                        switch(obj.name){
                            case "circle":
                                obj.attributes = {
                                    cx:e.getAttribute("cx"),
                                    cy:e.getAttribute("cy"),
                                    r:e.getAttribute("r"),
                                }
                            break;
                            case "ellipse":
                                obj.attributes = {
                                    cx:e.getAttribute("cx"),
                                    cy:e.getAttribute("cy"),
                                    rx:e.getAttribute("rx"),
                                    ry:e.getAttribute("ry"),
                                }
                            break;
                            case "line":
                                obj.attributes = {
                                    x1:e.getAttribute("x1"),
                                    y1:e.getAttribute("y1"),
                                    x2:e.getAttribute("x2"),
                                    y2:e.getAttribute("y2"),
                                }
                            break;
                            case "rect":
                                obj.attributes = {
                                    x:e.getAttribute("x"),
                                    y:e.getAttribute("y"),
                                    width:e.getAttribute("width"),
                                    height:e.getAttribute("height"),
                                    rx:e.getAttribute("rx"),
                                    ry:e.getAttribute("ry"),
                                }
                            break;
                            case "polyline":
                                obj.attributes = {points:e.getAttribute("points")}
                            break;
                            case "polygon":
                                obj.attributes = {points:e.getAttribute("points")}
                            break;
                            case "path":
                                obj.attributes = {d:e.getAttribute("d")}
                            break;
                        }
                        if(params.attributes){
                            obj.attributes = {...obj.attributes,...params.attributes}
                        }
                        let result = false
                        if(obj.attributes){
                            if(Object.keys(obj.attributes).length>0){
                                let svgp = svg_to_path(obj)
                                if(params.path_only){
                                    result = svgp
                                }else{
                                    result = svg_path_to_points(svgp)
                                }
                            }
                        }
                        return result
                    }
                    static is_point_on_line(point,line){
                        let result = false;
                        if (!Array.isArray(point) || !Array.isArray(line) || line.length < 2) {
                            return result;
                        }
                        let [px, py] = point;
                        let [x1, y1] = line[0];
                        let [x2, y2] = line[1];
                        if (x1 === x2 && y1 === y2) {
                            return px === x1 && py === y1;
                        }
                        let cross = (py - y1) * (x2 - x1) - (px - x1) * (y2 - y1);
                        if (Math.abs(cross) > Number.EPSILON) {
                            return result;
                        }
                        let dot = (px - x1) * (x2 - x1) + (py - y1) * (y2 - y1);
                        if (dot < 0) {
                            return result;
                        }
                        let squaredLength = Math.pow(x2 - x1, 2) + Math.pow(y2 - y1, 2);
                        if (dot > squaredLength) {
                            return result;
                        }
                        result = true;
                        return result;
                    }
                    static calc_intersect_point(lineA,lineB,mode=null) {
                        let [[x1,y1],[x2,y2]] = [[lineA[0][0],lineA[0][1]],[lineA[1][0],lineA[1][1]]]
                        let [[x3,y3],[x4,y4]] = [[lineB[0][0],lineB[0][1]],[lineB[1][0],lineB[1][1]]]
                        let det = (x1 - x2) * (y3 - y4) - (y1 - y2) * (x3 - x4)
                        let result = false
                        if(det!==0){
                            let t = ((x1 - x3) * (y3 - y4) - (y1 - y3) * (x3 - x4)) / det
                            let u = ((x1 - x3) * (y1 - y2) - (y1 - y3) * (x1 - x2)) / det
                            if (t >= 0 && t <= 1 && u >= 0 && u <= 1) {
                                let px = x1 + t * (x2 - x1)
                                let py = y1 + t * (y2 - y1)
                                result = [[px,py]]
                            }
                        }else{
                            if(mode===null){
                                mode = "intersect"
                            }
                            if(
                                swf_geom.is_point_on_line(lineA[0],lineB) || 
                                swf_geom.is_point_on_line(lineA[1],lineB) ||
                                swf_geom.is_point_on_line(lineB[0],lineA) ||
                                swf_geom.is_point_on_line(lineB[1],lineA)
                            ){
                                let super_line_unsorted = [...lineA,...lineB]
                                let super_line = []
                                let super_line_index = []
                                let super_line_object = {}
                                $.each(super_line_unsorted,function(k,v){
                                    let n_index = Math.round(Math.hypot(...v)*1000000)
                                    super_line_index.push(n_index)
                                    super_line_object[String(n_index)] = v
                                })
                                super_line_index.sort((a,b)=>a-b)
                                $.each(super_line_index,function(k,v){
                                    super_line.push(super_line_object[String(v)])
                                })
                                super_line = swf_geom.clean({points:super_line,clockwise:false,sort:false,simplify:false})
                                let tmp_result = []
                                switch(mode){
                                    case "max_coor":
                                        tmp_result = [super_line[0],super_line[super_line.length-1]]
                                    break;
                                    case "min_coor":
                                    case "intersect":
                                        let c = swf_geom.calc_centroid(super_line)
                                        let c_array = swf_geom.closest_array(c,super_line)
                                        let c_result = []
                                        $.each(c_array,function(k,v){
                                            if(swf_geom.is_point_on_line(v,lineA) && swf_geom.is_point_on_line(v,lineB)){
                                                c_result.push(v)
                                            }
                                        })
                                        if(c_result.length>0){
                                            tmp_result = swf_geom.clean({points:c_result,clockwise:false,sort:false,simplify:false})
                                        }
                                    break;
                                    case "max_length":
                                        let d_max = 0
                                        $.each(super_line,function(k,v){
                                            if(k>0){
                                                let k_prev = k-1
                                                let d = swf_geom.calc_distance([super_line[k_prev],v])
                                                if(d>d_max){
                                                    d_max = d
                                                    tmp_result = [super_line[k_prev],v]
                                                }
                                            }
                                        })
                                    break;
                                    case "min_length":
                                        let d_min = Infinity
                                        $.each(super_line,function(k,v){
                                            if(k>0){
                                                let k_prev = k-1
                                                let d = swf_geom.calc_distance([super_line[k_prev],v])
                                                if(d<d_min){
                                                    d_min = d
                                                    tmp_result = [super_line[k_prev],v]
                                                }
                                            }
                                        })
                                    break;
                                    case "super_line":
                                        tmp_result = super_line
                                    break;
                                }

                                if(tmp_result.length>1){
                                    result = []
                                    if(swf_geom.is_point_on_line(tmp_result[0],lineA) && swf_geom.is_point_on_line(tmp_result[0],lineB)){
                                        result.push(tmp_result[0])
                                    }
                                    if(swf_geom.is_point_on_line(tmp_result[1],lineA) && swf_geom.is_point_on_line(tmp_result[1],lineB)){
                                        result.push(tmp_result[1])
                                    }
                                    if(mode=="intersect"){
                                        result = [...tmp_result]
                                    }
                                    if(result.length>1){
                                        let main_bearing = swf_geom.calc_bearing([super_line[0],super_line[super_line.length-1]])
                                        let result_bearing = swf_geom.calc_bearing([result[0],result[1]])
                                        let swap_bearing = swf_geom.calc_bearing([result[1],result[0]])
                                        if(main_bearing!=result_bearing && main_bearing == swap_bearing){
                                            result = [result[1],result[0]]
                                        }
                                    }
                                }
                                if(result){
                                    if(result.length==0){
                                        result = false
                                    }
                                }
                            }
                        }
                        return result;
                    }
                    static is_point_in_polygon(point,polygon){
                        let inside = false;
                        let [x,y] = [point[0],point[1]]
                        for (let i = 0, j = polygon.length - 1; i < polygon.length; j = i++) {
                            let [xi, yi] = polygon[i]
                            let [xj, yj] = polygon[j]

                            let intersect = ((yi > y) !== (yj > y)) && (x < (xj - xi) * (y - yi) / (yj - yi) + xi)
                            if (intersect) inside = !inside;
                        }
                        return inside;
                    }
                    static get_type(shape){
                        let type = null
                        let result = {t:null,xys:[]}
                        if(typeof shape[0] == "number"){
                            type = "point"
                        }else if(shape[0] instanceof Array){
                            if(shape[0].length>0){
                                if(typeof shape[0][0] == "number"){
                                    type = "line"
                                }else{
                                    if(shape[0][0].length>0){
                                        if(typeof shape[0][0][0] == "number"){
                                            type = "polygon"
                                        }
                                    }
                                }
                            }
                        }
                        result.t = type
                        switch(type){
                            case "polygon":
                                $.each(shape,function(k,v){
                                    let n_v = swf_geom.clean({points:[...v],simplify:false,sort:false,polygon:true})
                                    if(n_v[0] != n_v[n_v.length-1]){
                                        n_v.push(n_v[0])
                                    }
                                    result.xys.push(n_v)
                                })
                            break;
                            case "line":
                                result.xys = swf_geom.clean({points:[...shape],simplify:false,sort:false,clockwise:false,})
                            break;
                            case "point":
                                result.xys = [...shape]
                            break;
                        }
                        return result
                    }
                    static is_intersect(shapeA,shapeB,touch=true){
                        let result = null
                        let types = [null,null]
                        let shapes = [...[shapeA],...[shapeB]]
                        $.each(shapes,function(k,v){
                            let t = swf_geom.get_type(v)
                            shapes[k] = t.xys
                            if(t.t == "polygon"){
                                shapes[k] = shapes[k][0]
                            }
                            types[k] = t.t
                        })
                        if( (types[0]) && (types[1]) ){
                            let ok_go = true
                            $.each(types,function(k,v){
                                let i0 = k
                                let i1 = (types.length - k - 1)
                                if(types[i0] == "point"){
                                    if(types[i1] == "line"){
                                        for(var i = 0;i<shapes[i1].length;i++){
                                            let n_i = (i+1)
                                            if(i==shapes[i1].length-1){
                                                n_i = 0
                                            }
                                            if(result === null){
                                                result = true
                                            }
                                            result = result && swf_geom.is_point_on_line(shapes[i0],shapes[i1])
                                        }
                                        ok_go = false
                                    }else if(types[i1] == "polygon"){
                                        result = swf_geom.is_point_in_polygon(shapes[i0],shapes[i1])
                                        if(!result && touch){
                                            for(var i = 0;i<shapes[i1].length;i++){
                                                let n_i = (i+1)
                                                if(i==shapes[i1].length-1){
                                                    n_i = 0
                                                }
                                                if(swf_geom.is_point_on_line(shapes[i0],[shapes[i1][i],shapes[i1][n_i]])){
                                                    result = true
                                                }
                                            }
                                        }
                                        ok_go = false
                                    }else if(types[i1] == "point"){
                                        result = false
                                        ok_go = false
                                    }
                                }else if(types[i1] == "point"){
                                    ok_go = false
                                }
                                if(ok_go){
                                    for(var j=0;j<shapes[i0].length;j++){
                                        let ok_calc_j = true
                                        let n_j = (j+1)
                                        if(j == shapes[i0].length-1){
                                            n_j = 0
                                        }
                                        let ptj0 = shapes[i0][j]
                                        let ptj1 = shapes[i0][n_j]
                                        if(j>0 && n_j == 0){
                                            if(types[i0] == "polygon"){
                                                if(ptj0 == ptj1){
                                                    ok_calc_j = false
                                                }
                                            }else{
                                                ok_calc_j = false
                                            }
                                        }
                                        if(ok_calc_j){
                                            for(var k=0;k<shapes[i1].length;k++){
                                                let ok_calc_k = true
                                                let n_k = (k+1)
                                                if(k == shapes[i1].length-1){
                                                    n_k = 0
                                                }
                                                let ptk0 = shapes[i1][k]
                                                let ptk1 = shapes[i1][n_k]
                                                if(k>0 && n_k == 0){
                                                    if(types[i0] == "polygon"){
                                                        if(ptk0 == ptk1){
                                                            ok_calc_k = false
                                                        }
                                                    }else{
                                                        ok_calc_k = false
                                                    }
                                                }
                                                if(ok_calc_k){
                                                    let intersect = swf_geom.calc_intersect_point(
                                                        [ptj0,ptj1],
                                                        [ptk0,ptk1]
                                                    )
                                                    if(intersect){
                                                        if(touch){
                                                            result = true
                                                        }
                                                        if(!touch){
                                                            if(typeof intersect[0] == "number"){
                                                                intersect = [intersect]
                                                            }
                                                            $.each(intersect,function(kint,vint){
                                                                if(swf_geom.is_xy_in_xys(vint,[[ptj0,ptj1],[ptk0,ptk1]])){
                                                                    result = false
                                                                }
                                                            })
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            })
                            if(!(result)){
                                result = next_is_intersect(types,shapes)
                                if(!result){
                                    result = next_is_intersect([types[1],types[0]],[shapes[1],shapes[0]])
                                }
                            }
                        }
                        function next_is_intersect(types,shapes){
                            let result = false
                            if(types[0] == "polygon"){
                                if(types[1] == "polygon"){
                                    result = null
                                    $.each(shapes[0],function(k0,v0){
                                        if(result === null){
                                            result = true
                                        }
                                        result = result && swf_geom.is_point_in_polygon(v0,shapes[1])
                                    })
                                    if(result === false){
                                        $.each(shapes[1],function(k1,v1){
                                            result = result && swf_geom.is_point_in_polygon(v1,shapes[0])
                                        })
                                    }
                                }else if(types[1] == "line"){
                                    result = true
                                    $.each(shapes[0],function(k0,v0){
                                        result = result && swf_geom.is_point_on_line(v0,shapes[1])
                                    })
                                    if(result === false){
                                        $.each(shapes[1],function(k1,v1){
                                            result = result && swf_geom.is_point_in_polygon(v1,shapes[0])
                                        })
                                    }
                                }
                            }else if(types[0] == "line"){
                                if(types[1] == "polygon"){
                                    result = true
                                    $.each(shapes[0],function(k0,v0){
                                        result = result && swf_geom.is_point_in_polygon(v0,shapes[1])
                                    })
                                    if(result === false){
                                        $.each(shapes[1],function(k1,v1){
                                            result = result && swf_geom.is_point_on_line(v1,shapes[0])
                                        })
                                    }
                                }else if(types[1] == "line"){
                                    result = true
                                    $.each(shapes[0],function(k0,v0){
                                        result = result && swf_geom.is_point_on_line(v0,shapes[1])
                                    })
                                    if(result === false){
                                        $.each(shapes[1],function(k1,v1){
                                            result = result && swf_geom.is_point_on_line(v1,shapes[0])
                                        })
                                    }
                                }
                            }
                            return result
                        }
                        return result
                    }
                    static union(polygonA,polygonB){
                        let A = [polygonA]
                        let B = [polygonB]
                        let result = null
                        if(swf_geom.is_intersect([polygonA],[polygonB])){
                            let clipper = new ClipperLib.Clipper();

                            // Convert [[[x,y],...]] → [{X,Y},...]
                            function toPolygon(arr) {
                                return arr[0].map(pt => ({ X: pt[0], Y: pt[1] }));
                            }

                            let subj = [toPolygon(A)];
                            let clip = [toPolygon(B)];

                            // Add them as subject + clip
                            clipper.AddPolygons(subj, ClipperLib.PolyType.ptSubject);
                            clipper.AddPolygons(clip, ClipperLib.PolyType.ptClip);

                            let solution = new ClipperLib.Polygons();

                            clipper.Execute(
                                ClipperLib.ClipType.ctUnion,
                                solution,
                                ClipperLib.PolyFillType.pftNonZero,
                                ClipperLib.PolyFillType.pftNonZero
                            );
                            result = solution.map(p => p.map(pt => [pt.X, pt.Y]));
                            result = result[0]
                            result = result.map((value)=>{return [value[0],value[1]]})
                        }
                        return result
                    }
                    static union_x(polygonA,polygonB){
                        let shapes = [polygonA,polygonB]
                        let result = null
                        if(swf_geom.is_intersect([polygonA],[polygonB])){
                            for(var i=0;i<2;i++){
                                let i0 = i
                                let i1 = (1-i)
                                let inside = true
                                $.each(shapes[i1],function(kp1,vp1){
                                    inside = inside && swf_geom.is_point_in_polygon(vp1,shapes[i0])
                                })
                                if(inside){
                                    result = shapes[i0]
                                }
                            }
                            if(result === null){
                                polygonA = swf_geom.clean({points:polygonA,simplify:false})
                                polygonB = swf_geom.clean({points:polygonB,simplify:false})
                                if(!(swf_geom.is_clockwise(polygonA))){
                                    polygonA.reverse()
                                }
                                if(!(swf_geom.is_clockwise(polygonB))){
                                    polygonB.reverse()
                                }
                                if(JSON.stringify(polygonA[polygonA.length-1]) != JSON.stringify(polygonA[0])){
                                    polygonA.push(polygonA[0])
                                }
                                if(JSON.stringify(polygonB[polygonB.length-1]) != JSON.stringify(polygonB[0])){
                                    polygonB.push(polygonB[0])
                                }
                                shapes = [polygonA,polygonB]
                                let mod_shapes = [[],[]]
                                let pendings = []
                                for(var i=0;i<2;i++){
                                    let k0 = i
                                    let v0 = shapes[k0]
                                    let k1 = (1 - i)
                                    let v1 = shapes[k1]
                                    $.each(shapes[k0],function(kfa,vfa){
                                        if(kfa>0){
                                            let prev_kfa = (kfa-1)
                                            let prev_vfa = shapes[k0][prev_kfa]
                                            let line0 = [prev_vfa,vfa]
                                            $.each(shapes[k1],function(kfb,vfb){
                                                if(kfb>0){
                                                    let prev_kfb = (kfb-1)
                                                    let prev_vfb = shapes[k1][prev_kfb]
                                                    let line1 = [prev_vfb,vfb]
                                                    let intersect_pt = swf_geom.calc_intersect_point(line0,line1)
                                                    if(intersect_pt){
                                                        $.each(intersect_pt,function(knpt,vnpt){
                                                            let n_index_pt = mod_shapes[k0].map((value)=>{return JSON.stringify([value[0],value[1]])}).indexOf(JSON.stringify(vnpt))
                                                            if(n_index_pt>-1){
                                                                mod_shapes[k0][n_index_pt][2] = 1
                                                                ,[...pendings]                                }else{
                                                                pendings.push(vnpt)
                                                            }
                                                            n_index_pt = mod_shapes[k1].map((value)=>{return JSON.stringify([value[0],value[1]])}).indexOf(JSON.stringify(vnpt))
                                                            if(n_index_pt>-1){
                                                                mod_shapes[k1][n_index_pt][2] = 1
                                                            }else{
                                                                pendings.push(vnpt)
                                                            }
                                                        })
                                                    }
                                                    // if(intersect_pt){
                                                    //     if(!(line0.map((value)=>{return JSON.stringify(value)}).includes(JSON.stringify(intersect_pt)))){
                                                    //         mod_shapes[k0].push([...intersect_pt,1,0])
                                                    //     }else{
                                                    //         let n_intersect_pt = swf_geom.calc_intersect_point(line0,line1,"intersect")
                                                    //         if(typeof n_intersect_pt[0] == "number"){
                                                    //             n_intersect_pt = [n_intersect_pt]
                                                    //         }
                                                    //         $.each(n_intersect_pt,function(knpt,vnpt){
                                                    //             let n_index_pt = mod_shapes[k0].map((value)=>{return JSON.stringify([value[0],value[1]])}).indexOf(JSON.stringify(vnpt))
                                                    //             if(n_index_pt>-1){
                                                    //                 mod_shapes[k0][n_index_pt][2] = 1
                                                    //             }else{
                                                    //                 pendings.push(vnpt)
                                                    //             }
                                                    //             n_index_pt = mod_shapes[k1].map((value)=>{return JSON.stringify([value[0],value[1]])}).indexOf(JSON.stringify(vnpt))
                                                    //             if(n_index_pt>-1){
                                                    //                 mod_shapes[k1][n_index_pt][2] = 1
                                                    //             }else{
                                                    //                 pendings.push(vnpt)
                                                    //             }
                                                    //         })
                                                    //     }
                                                    // }else{
                                                    //     intersect_pt = swf_geom.calc_intersect_point(line0,line1,"intersect")
                                                    //     if(intersect_pt){
                                                    //         $.each(intersect_pt,function(knpt,vnpt){
                                                    //             let n_index_pt = mod_shapes[k0].map((value)=>{return JSON.stringify([value[0],value[1]])}).indexOf(JSON.stringify(vnpt))
                                                    //             if(n_index_pt>-1){
                                                    //                 mod_shapes[k0][n_index_pt][2] = 1
                                                    //             }else{
                                                    //                 pendings.push(vnpt)
                                                    //             }
                                                    //             n_index_pt = mod_shapes[k1].map((value)=>{return JSON.stringify([value[0],value[1]])}).indexOf(JSON.stringify(vnpt))
                                                    //             if(n_index_pt>-1){
                                                    //                 mod_shapes[k1][n_index_pt][2] = 1
                                                    //             }else{
                                                    //                 pendings.push(vnpt)
                                                    //             }
                                                    //         })
                                                    //     }
                                                    // }
                                                }
                                            })
                                            if(!(mod_shapes[k0].map((value)=>{return JSON.stringify([value[0],value[1]])}).includes(JSON.stringify(vfa)))){
                                                mod_shapes[k0].push([...vfa,0,0])
                                            }
                                        }else{
                                            mod_shapes[k0].push([...vfa,0,0])
                                        }
                                    })
                                }

                                pendings = swf_geom.clean({points:pendings,simplify:false})
                                $.each(pendings,function(kp,vp){
                                    for(var i=0;i<2;i++){
                                        let pure_pt = mod_shapes[i].map((value)=>{return [value[0],value[1]]})
                                        let n_index_pt = swf_geom.xy_in_xys(vp,pure_pt)
                                        if(n_index_pt>-1){
                                            mod_shapes[i][n_index_pt][2] = 1
                                        }else{
                                            let max_a = Number(mod_shapes[i].length)
                                            for(var a=0;a<max_a;a++){
                                                let i0 = a
                                                let i1 = a+1
                                                if(a == max_a-1){
                                                    i1 = 0
                                                }
                                                let line_i = [
                                                    [mod_shapes[i][i0][0],mod_shapes[i][i0][1]],
                                                    [mod_shapes[i][i1][0],mod_shapes[i][i1][1]],
                                                ]
                                                let pt_i = [
                                                    vp[0],
                                                    vp[1]
                                                ]
                                                if(swf_geom.is_point_on_line(pt_i,line_i)){
                                                    if(swf_geom.xy_in_xys(pt_i,mod_shapes[i].map((value)=>{return [value[0],value[1]]}))<0){
                                                        mod_shapes[i].splice(i0+1,0,[...pt_i,1,0])
                                                    }
                                                }
                                            }
                                        }
                                    }
                                })
                                mod_shapes[0] = swf_geom.clean({points:mod_shapes[0],simplify:false,sort:false,})
                                mod_shapes[1] = swf_geom.clean({points:mod_shapes[1],simplify:false,sort:false,})
                                let new_shape = []
                                let new_shape_index = []
                                let n_i = 0
                                let n_j = 0
                                let current_pt = null
                                let continue_flag = true
                                while(continue_flag){
                                    current_pt = mod_shapes[n_i][n_j]
                                    if(swf_geom.is_point_in_polygon(current_pt,shapes[(1-n_i)])){
                                        if(current_pt[2] == 0){
                                            n_j++
                                            if(n_j>=mod_shapes[n_i].length){
                                                n_j = 0
                                            }
                                            current_pt = mod_shapes[n_i][n_j]
                                        }else{
                                            current_pt[3] = 1
                                        }
                                    }
                                    if(current_pt){
                                        if(current_pt[3] == 0){
                                            if(current_pt[2] == 1){
                                                let nn_i = mod_shapes[(1-n_i)].map((value)=>{return JSON.stringify([value[0],value[1]])}).indexOf(JSON.stringify([current_pt[0],current_pt[1]]))
                                                if(nn_i>-1){
                                                    if(nn_i+1<mod_shapes[(1-n_i)].length){
                                                        nn_i = nn_i+1
                                                    }else{
                                                        nn_i = 0
                                                    }
                                                    if(!(swf_geom.is_point_in_polygon(mod_shapes[(1-n_i)][nn_i],shapes[n_i]))){
                                                        n_i = (1-n_i)
                                                        n_j = nn_i
                                                    }else{
                                                        n_j++
                                                    }
                                                }
                                            }else{
                                                n_j++
                                            }
                                            if(n_j>=mod_shapes[n_i].length){
                                                n_j = 0
                                            }
                                        }else{
                                            if(current_pt[2] == 1){
                                                let nn_i = mod_shapes[(1-n_i)].map((value)=>{return JSON.stringify([value[0],value[1]])}).indexOf(JSON.stringify([current_pt[0],current_pt[1]]))
                                                if(nn_i>-1){
                                                    if(nn_i+1<mod_shapes[(1-n_i)].length){
                                                        nn_i = nn_i+1
                                                    }else{
                                                        nn_i = 0
                                                    }
                                                    if(mod_shapes[(1-n_i)][nn_i][3] == 0){
                                                        n_i = (1-n_i)
                                                        n_j = (nn_i)
                                                    }
                                                }
                                            }
                                        }
                                        if(current_pt){
                                            if(!(new_shape_index.includes(JSON.stringify(current_pt)))){
                                                current_pt[3] = 1
                                                new_shape_index.push(JSON.stringify(current_pt))
                                                new_shape.push(current_pt)
                                            }else{
                                                continue_flag = false
                                            }
                                        }
                                    }
                                }
                                if(new_shape.length>0){
                                    result = new_shape
                                }
                            }
                        }
                        if(result instanceof Array){
                            result = result.map((value)=>{return [value[0],value[1]]})
                        }
                        return result
                    }
                }
            </script>
            