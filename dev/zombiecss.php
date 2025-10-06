<style type="text/css">
html {
    height: 100%;
    margin-bottom: 1px;
}
body {
    color: #bcb;
    font-family: trebuchet ms, verdana;
}
/*================================================== */
/*================================================== */
/* *****************Map formatting***************** */
/* div containing map */
div.fm {
    width: 300px;
    position: relative;
    z-index: 98;
    top: 11px;
    left: 11px;
    margin-right: 11px;
}
/* suburblink */
input.sl {
    border: 0px;
    background: transparent;
    color: #f99;
    text-decoration: none;
    font-weight: bold;
    font-size: medium;
}
/* general overlays */
div.fog,
table.c.fxMap div.border {
    width: 300px;
    height: 300px;
    margin-right: -300px;
    margin-bottom: -300px;
    opacity: 0.3;
filter: alpha(opacity=30);
}
/* fog overlay */
div.fog,
div.building {
    width: 100px;
    height: 100px;
    margin-right: -100px;
    margin-bottom: -100px;
    text-align:center;
}
div.fog {
    background-color: #000000;
    opacity: 0.5;
filter: alpha(opacity=50);
}
/* border overlay */
table.c.fxMap div.border { background-image: url('http://www.cursedtower.com/zombie/img/buildings/border.gif') }
/* map cells */
table.c.fxMap tr + tr td.b,
table.c.bn.fxMap td,
table.nt.fxMap td {
    background-repeat: no-repeat;
    border: 0px;
    width: 100px;
    height: 100px;
    vertical-align: top !important;
}
/* map buttons */
table.c.fxMap input.ml,
table.c.fxMap input.md,
table.c.fxMap input.mr,
table.c.bn.fxMap input.m,
table.nt.fxMap input.m {
    color: #FFFFFF;
    background: #223322;
    opacity: 0.7;
filter: alpha(opacity=70);
    width: 98px;
    padding: 0px;
    margin: 1px;
    font-size: x-small;
    border-width: 0px;
}
table.c.fxMap input.ml { background: #555522 }
table.c.fxMap input.mr {
    background: #000000;
    color: #FF0000;
}
table.c.bn.fxMap { border: 2px solid #1D4088 }
table.nt.fxMap { border-spacing: 0px }
table.nt.fxMap td { padding: 0px !important }
table.nt.fxMap    tr { height: 100px }
/* ===[ Quick fix for renaming ]=== */
/* map cells */
table.c.t2 tr + tr td.b,
table.c.bn.t2 td,
table.nt.t2 td {
    background-repeat: no-repeat;
    border: 0px;
    width: 100px;
    height: 100px;
    vertical-align: top !important;
}
/* map buttons */
table.c.t2 input.ml,
table.c.t2 input.md,
table.c.bn.t2 input.m,
table.nt.t2 input.m {
    color: #FFFFFF;
    background: #223322;
    opacity: 0.7;
filter: alpha(opacity=70);
    width: 98px;
    padding: 0px;
    margin: 1px;
    font-size: x-small;
    border-width: 0px;
}
table.c.t2 input.ml { background: #555522 }
table.c.bn.t2 { border: 2px solid #1D4088 }
table.nt.t2 { border-spacing: 0px }
table.nt.t2 td { padding: 0px !important }
/*================================================== */
/*================================================== */

a {
    color: #f99;
    text-decoration: none;
}
a:visited { color: #c99 }
a.plink {
    color: #f99;
    text-decoration: none;
}
a.plink:visited { color: #c99 }
span.m {
    color: #c00;
    background: #fff;
    padding: 4px;
}
input.m {
    color: #c00;
    background: #fff;
    padding: 2px 0px;
    margin: 0px;
    font-size: 80%;
    border-width: 2px;
}
input.md {
    color: #c00;
    background: #ddd;
    padding: 2px 0px;
    margin: 2px;
    font-size: 80%;
    border-width: 2px;
}
input.ml {
    color: #c00;
    background: #ff9;
    padding: 2px 0px;
    margin: 2px;
    font-size: 80%;
    border-width: 2px;
}
input.mrl {
    color: #c00;
    background: #cc9;
    padding: 2px 0px;
    margin: 2px;
    font-size: 80%;
    border-width: 2px;
}
input.mr {
    color: #c00;
    background: #aaa;
    padding: 2px 0px;
    margin: 2px;
    font-size: 80%;
    border-width: 2px;
    border-color: #999;
}
input.sum {
    color: #fff;
    background: #3B5998;
    padding: 4px;
    margin: 0px;
    font-size: 120%;
    border-width: 2px;
}
.start {
    background: #eee;
    padding: 4px;
    margin: 0px;
    font-size: 120%;
    border: 2px #fff outset;
}
.usables {
    position: relative;
    float:left;
}
.fl {
    position: relative;
    float:left;
}
.cac {
    background: #1D4088;
    padding: 4px;
    color: #fff;
    margin: 8px;
    font-size: 120%;
    border: 2px #1D4088 outset;
}
.cac.visited { color: #fff }
form {
    padding: 0px;
    margin: 0px;
    display: inline;
    clear: both;
}
form.a {
    padding: 4px;
    margin: 2px;
    background: #3B5998;
    color: #efe;
    line-height: 35px;
    vertical-align: middle;
    border: 0px #000 solid;
    height: 20px;
    white-space: nowrap;
}

.cl {
    clear: left;
    padding-top: 1px;
}
table.c {
    background: #666;
    border-spacing: 0px;
    text-align: center;
    color: #000;
    width: 300px;
    padding: 0px;
    margin: 0px;
}
table.signup {
    background: #444;
    padding: 4px;
}
table.signup td { padding: 8px }
td.b {
    background: #eee;
    height: 100px;
    min-width: 100px;
    padding: 0px;
    margin: 0px;
    border: 0px;
}
td.l {
    border: 3px solid;
    border-color: #000;
}
.fz {
    font-size: x-small;
    color: #000;
    text-decoration: none;
    background: #eee;
    border: 1px solid #000;
    padding: 1px 2px;
    text-align:center;
    margin:auto;
}
.f1 {
    font-size: x-small;
    color: #000;
    text-decoration: none;
    background: #efe;
    border: 1px solid #000;
    padding: 1px 2px;
    text-align:center;
    margin:auto;
}
.f2 {
    font-size: x-small;
    color: #000;
    text-decoration: none;
    background: #eef;
    border: 1px solid #000;
    padding: 1px 2px;
    text-align:center;
    margin:auto;
}
.f3 {
    font-size: x-small;
    color: #000;
    text-decoration: none;
    background: #fee;
    border: 1px solid #000;
    padding: 1px 2px;
    text-align:center;
    margin:auto;
}
.f {
    font-size: x-small;
    color: #000;
    text-decoration: none;
    background: #fff;
    border: 1px solid #000;
    padding: 1px 2px;
    text-align:center;
    margin:auto;
}
.f:visited { color: #222 }
td.cx {
    background: #ddd;
    border: 5px #eee inset;
}
td.cxr {
    background: #aaa;
    border: 5px #bbb inset;
}
td.cxd {
    background: #555;
    border: 5px #666 inset;
}
td.c0 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c0.gif') }
td.c1 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c1.gif') }
td.c2 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c2.gif') }
td.c3 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c3.gif') }
td.c4 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c4.gif') }
td.c5 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c5.gif') }
td.c6 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c6.gif') }
td.c7 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c7.gif') }
td.c8 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c8.gif') }
td.c8b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c8b.gif') }
td.c8c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c8c.gif') }
td.c8d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c8d.gif') }
td.c9 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c9.gif') }
td.c9b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c9b.gif') }
td.c9c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c9c.gif') }
td.c9d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c9d.gif') }
td.c10 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c10.gif') }
td.c10b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c10b.gif') }
td.c10c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c10c.gif') }
td.c10d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c10d.gif') }
td.c11 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c11.gif') }
td.c11b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c11b.gif') }
td.c11c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c11c.gif') }
td.c11d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c11d.gif') }
td.c12 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c12.gif') }
td.c12b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c12b.gif') }
td.c12c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c12c.gif') }
td.c12d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c12d.gif') }
td.c13 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c13.gif') }
td.c14 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c14.gif') }
td.c15 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c15.gif') }
td.c16 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c16.gif') }
td.c17 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c17.gif') }
td.c18 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c18.gif') }
td.c19 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c19.gif') }
td.c20 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c20.gif') }
td.c21 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c21.gif') }
td.c22 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c22.gif') }
td.c23 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c23.gif') }
td.c24 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c24.gif') }
td.c25 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c25.gif') }
td.c26 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c26.gif') }
td.c27 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c27.gif') }
td.c28 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c28.gif') }
td.c29 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c29.gif') }
td.c30 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c30.gif') }
td.c31 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c31.gif') }
td.c32 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c32.gif') }
td.c33 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c33.gif') }
td.c34 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34.gif') }
td.c34b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34b.gif') }
td.c34c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34c.gif') }
td.c34d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34d.gif') }
td.c34e { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34e.gif') }
td.c34f { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34f.gif') }
td.c34g { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34g.gif') }
td.c34h { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34h.gif') }
td.c34i { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34i.gif') }
td.c35 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34.gif') }
td.c35b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34b.gif') }
td.c35c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34c.gif') }
td.c35d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34d.gif') }
td.c35e { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34e.gif') }
td.c35f { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34f.gif') }
td.c35g { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34g.gif') }
td.c35h { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34h.gif') }
td.c35i { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34i.gif') }
td.c36 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34.gif') }
td.c36b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34b.gif') }
td.c36c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34c.gif') }
td.c36d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34d.gif') }
td.c36e { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34e.gif') }
td.c36f { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34f.gif') }
td.c36g { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34g.gif') }
td.c36h { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34h.gif') }
td.c36i { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34i.gif') }
td.c37 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34.gif') }
td.c37b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34b.gif') }
td.c37c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34c.gif') }
td.c37d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34d.gif') }
td.c37e { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34e.gif') }
td.c37f { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34f.gif') }
td.c37g { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34g.gif') }
td.c37h { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34h.gif') }
td.c37i { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34i.gif') }
td.c38 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34.gif') }
td.c38b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34b.gif') }
td.c38c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34c.gif') }
td.c38d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34d.gif') }
td.c38e { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34e.gif') }
td.c38f { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34f.gif') }
td.c38g { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34g.gif') }
td.c38h { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34h.gif') }
td.c38i { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34i.gif') }
td.c39 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34.gif') }
td.c39b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34b.gif') }
td.c39c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34c.gif') }
td.c39d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34d.gif') }
td.c39e { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34e.gif') }
td.c39f { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34f.gif') }
td.c39g { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34g.gif') }
td.c39h { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34h.gif') }
td.c39i { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34i.gif') }
td.c40 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34.gif') }
td.c40b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34b.gif') }
td.c40c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34c.gif') }
td.c40d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34d.gif') }
td.c40e { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34e.gif') }
td.c40f { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34f.gif') }
td.c40g { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34g.gif') }
td.c40h { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34h.gif') }
td.c40i { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34i.gif') }
td.c41 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34.gif') }
td.c41b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34b.gif') }
td.c41c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34c.gif') }
td.c41d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34d.gif') }
td.c41e { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34e.gif') }
td.c41f { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34f.gif') }
td.c41g { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34g.gif') }
td.c41h { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34h.gif') }
td.c41i { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c34i.gif') }
td.c42 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c42.gif') }
td.c42b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c42b.gif') }
td.c42c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c42c.gif') }
td.c42d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c42d.gif') }
td.c42e { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c42e.gif') }
td.c42f { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c42f.gif') }
td.c42g { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c42g.gif') }
td.c42h { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c42h.gif') }
td.c42i { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c42i.gif') }
td.c42j { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c42j.gif') }
td.c42k { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c42k.gif') }
td.c42l { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c42l.gif') }
td.c42m { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c42m.gif') }
td.c43 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c43.gif') }
td.c44 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c44.gif') }
td.c45 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c45.gif') }
td.c46 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c46.gif') }
td.c47 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c47.gif') }
td.c48 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c48.gif') }
td.c49 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c49.gif') }
td.c50 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c50.gif') }
td.c51 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c51.gif') }
td.c52 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c52.gif') }
td.c53 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c53.gif') }
td.c54 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c54.gif') }
td.c55 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c55.gif') }
td.c56 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c56.gif') }
td.c57 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c57.gif') }
td.c58 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c58.gif') }
td.c59 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c59.gif') }
td.c60 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c60.gif') }
td.c61 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c61.gif') }
td.c62 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c62.gif') }
td.c63 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c63.gif') }
td.c64 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c64.gif') }
td.c65 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c65.gif') }
td.c66 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c66.gif') }
td.c67 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c67.gif') }
td.c68 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c68.gif') }
td.c69 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c69.gif') }
td.c70 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c70.gif') }
td.c71 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c71.gif') }
td.c72 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c72.gif') }
td.c73 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c73.gif') }
td.c74 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c74.gif') }
td.c75 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c75.gif') }
td.c76 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c76.gif') }
td.c77 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c77.gif') }
td.c78 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c78.gif') }
td.c79 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c79.gif') }
td.c80 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c80.gif') }
td.c81 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c81.gif') }
td.c82 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c82.gif') }
td.c83 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c83.gif') }
td.c84 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c84.gif') }
td.c85 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c85.gif') }
td.c100 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_c100.gif') }
td.fog {
    border: 0px;
    background-image: url('./img/fog.jpg');
}
p.ft { font-size: smaller }
.cp {
    vertical-align: top;
    width: 300px;
}
h1 {
    background: #627AAD;
    padding: 2px;
    vertical-align: top;
    border: #1D4088 solid;
    border-width: 2px;
    margin: 0px;
    text-align: right;
}
h2 {
    background: #627AAD;
    padding: 2px 8px;
    vertical-align: top;
    border: #1D4088 solid;
    border-width: 2px;
    margin: 0px;
}
.gp {
    background: #627AAD;
    padding: 16px;
    vertical-align: top;
    border: #1D4088 solid;
    border-width: 4px;
}
.gp2 {
    background: #627AAD;
    padding: 16px;
    vertical-align: top;
    border: #1D4088 solid;
    border-width: 4px;
    width: 420px;
}
.gt {
    background: #627AAD;
    padding: 8px;
    border: #3B5998 solid;
    border-width: 2px;
}
.sms {
    background: #1D4088;
    padding: 16px;
    border: #627AAD solid;
    border-width: 2px;
    font-size: 1.1em;
    color: #000;
    font-family: small fonts,monospace;
}
.sms p {
    padding: 0px;
    margin: 0px;
}
.smsi {
    background: #1D4088;
    border: #000 solid;
    border-width: 2px;
    font-size: 1.1em;
    color: #000;
    font-family: small fonts,monospace;
}
.smss {
    background: #3B5998;
    font-size: 1.0em;
    font-size: 1.1em;
    border: #000 solid;
    border-width: 2px;
    padding: 2px;
    color: #000;
    font-family: small fonts,monospace;
}
.sms hr {
    background-color: #000;
    height: 2px;
    color: #000;
    padding: 0px;
    margin: 16px 0px;
    border: 0px;
}
.apw {
    color: #900;
    background: #627AAD;
}
.y {
    font-size: smaller;
    background: #3B5998;
    padding: 4px;
    border: 1px #3B5998 outset;
}
.ys {
    font-size: smaller;
    background: #3B5998;
    padding: 0px 2px;
    border: 1px #3B5998 outset;
    margin: 0px 0px 0px 10px;
}
.fa { margin: 8px 20px }
h1.prof {
    border: 1px solid #050;
    background: #efe;
    padding: 4px;
    margin: 0px;
    color: #040;
}
.sb {
    color: #ddd;
    background: #888;
    font-weight: bold;
    border: #444 solid;
    border-width: 0px 0px 2px 0px;
    height:24px !important;
}
.sm { font-size: smaller }
.xsm { font-size: 70% }
.slim {
    vertical-align: top;
    background: #1D4088;
    padding: 4px;
}
.slam {
    vertical-align: top;
    padding: 4px;
}
h1.smh {
    font-size: 100%;
    display: inline;
    border: none;
    background: none;
    padding: 0px;
    margin: 0px;
}
li.buy { color: #3B5998 }
.sus { font-size: 70% }
hr {
    background-color: #1D4088;
    height: 1px;
    color: #1D4088;
    padding: 0px;
    margin: 16px 0px;
}
.flav {
    margin: 2px;
    background-color: #627AAD;
    padding: 4px 8px;
}
.fnews {
    text-align: left;
    border: 4px #343 solid;
    padding: 8px;
    margin: 24px 4px 0px 4px;
    font-size: 0.9em;
    background-color: #1D4088;
    color: #3B5998;
}
.fnews ul { padding: 8px 0px 0px 16px }
.fnews h4 { margin: 4px }
i.ls {
    font-size: 0.8em;
    color: #9a9;
}
table.con tr td {
    text-align: center;
    padding: 4px;
}
table.prof tr td { padding: 8px }
table.prof { margin: 8px }
.adv {
    font-size: 0.6em;
    text-align: center;
}
table.nt {
    border: 2px #000 solid;
    padding: 0px;
    margin: 16px;
    background: #000;
}
table.nt tr td {
    text-align: center;
    color: #000;
    margin: 0px;
    width: 20px;
    height: 20px;
    padding: 4px;
    border: 0px;
    border-spacing: 0px;
}
.ad {
    background: #1D4088;
    font-size: 0.6em;
    text-align: center;
    width: 300px;
    padding: 0px 4px 4px 4px;
}
.ad img { background: #000 }
.con1 {
    font-weight: bold;
    color: #999;
}
.con2 {
    font-weight: bold;
    color: #a00;
}
.con3 {
    font-weight: bold;
    color: #a80;
}
.con4 {
    font-weight: bold;
    color: #bb0;
}
.con5 {
    font-weight: bold;
    color: #0b0;
}
.con6 {
    font-weight: bold;
    color: #009;
}
.con7 {
    font-weight: bold;
    color: #a5a;
}
.con8 {
    font-weight: bold;
    color: #000;
}
.con9 {
    font-weight: bold;
    color: #ccc;
}
.con10 {
    font-weight: bold;
    color: #627AAD;
}
.con1:visited {
    font-weight: bold;
    color: #999;
}
.con2:visited {
    font-weight: bold;
    color: #a00;
}
.con3:visited {
    font-weight: bold;
    color: #a80;
}
.con4:visited {
    font-weight: bold;
    color: #bb0;
}
.con5:visited {
    font-weight: bold;
    color: #0b0;
}
.con6:visited {
    font-weight: bold;
    color: #009;
}
.con7:visited {
    font-weight: bold;
    color: #a5a;
}
.con8:visited {
    font-weight: bold;
    color: #000;
}
.con9:visited {
    font-weight: bold;
    color: #eee;
}
.con10:visited {
    font-weight: bold;
    color: #627AAD;
}
.cps {
    background-color: #1D4088;
    color: #fff;
}
.cp1 { background-color: #999 }
.cp2 { background-color: #900 }
.cp3 { background-color: #950 }
.cp4 { background-color: #990 }
.cp5 { background-color: #090 }
.cp6 { background-color: #009 }
.cp7 { background-color: #909 }
.cp8 { background-color: #000 }
.cp9 { background-color: #ccc }
.cpn {
    background-color: #666;
    font-style: italic;
}
.ptt { font-family: verdana }
.lob {
    background: #1D4088;
    padding: 8px;
    margin: 8px 0px 0px 0px;
}
.inf { color: #7c7 }
.trg { color: #c77 }
.fe { color: #9a9 }
i.lsfe {
    font-size: 0.8em;
    color: #9a9;
}
.prfield {
    text-align: right;
    padding: 4px;
    vertical-align: top;
    font-weight: bold;
}
.prsum { font-size: 0.7em }
.prbox { padding: 4px }
.prtab {
    width: 95%;
    padding: 8px 0px;
}
.spref {
    white-space: nowrap;
    background: #627AAD;
    border: 1px solid #627AAD;
    padding: 0px 4px;
}
.proferror { color: #f99 }
.mutual { background: #627AAD }
.vidtable {
    border: 4px #000 solid;
    background: #000;
    width: 300px;
    height: 100px;
    padding: 4px;
    margin: 8px;
    float: left;
}
.vidimage {
    width: 80px;
    padding: 0px 8px 0px 0px;
}
.vidtitle {
    color: #fff;
    font-size: 1.2em;
    background: #000;
}
.vidloc {
    color: #090;
    font-size: 0.7em;
    font-family: monospace;
}
.vidstamp {
    color: #090;
    text-align: right;
    font-size: 0.8em;
    font-family: monospace;
}
.filmpop {
    background: #000;
    color: #090;
    padding: 16px;
    margin: 8px;
    font-weight: bold;
}
.romero {
    background: #000;
    padding: 8px;
    vertical-align: top;
    border: #1D4088 solid;
    border-width: 4px;
    text-align: center;
    margin: 0px 0px 8px 0px;
    font-size: 0.9em;
    color: #fff;
}
.diaryside {
    background: #000;
    padding: 0px;
    border-width: 0px;
    text-align: center;
    margin: 0px 0px 4px 0px;
}
.competition {
    background: #627AAD;
    padding: 8px;
    border: #3B5998 solid;
    border-width: 2px;
    font-size: 0.9em;
}
.smallprint { font-size: 0.7em }
.gamemessage { min-height: 40px }
td.lightgrw {
    background-image: url('./img/lights_grw.png');
    background-position: top left;
    background-repeat: no-repeat;
}
td.lightgr {
    background-image: url('./img/lights_gr.png');
    background-position: top left;
    background-repeat: no-repeat;
}
td.lightrw {
    background-image: url('./img/lights_rw.png');
    background-position: top left;
    background-repeat: no-repeat;
}
td.lightgw {
    background-image: url('./img/lights_gw.png');
    background-position: top left;
    background-repeat: no-repeat;
}
td.lightg {
    background-image: url('./img/lights_g.png');
    background-position: top left;
    background-repeat: no-repeat;
}
td.lightr {
    background-image: url('./img/lights_r.png');
    background-position: top left;
    background-repeat: no-repeat;
}
td.lightw {
    background-image: url('./img/lights_w.png');
    background-position: top left;
    background-repeat: no-repeat;
}
ul.binoc { margin: -24px 0px 0px 0px }
/* *****************General Formatting*****************
   ================================================== */
td.gp { border: 0px }
/* health labels */
div.gt table td > span {
    font-size: x-small;
    text-decoration: none;
    border: 1px solid #000;
    position: relative;
    bottom: 2px;
    left: -3px;
    padding: 0px 3px;
    z-index: 90;
}
/* health label colors */
span.hpFull {
    background: #555;
    color: #fff;
}
span.hp5 {
    background: #5dd844;
    color: #000;
}
span.hp4 {
    background: #91e24e;
    color: #000;
}
span.hp3 {
    background: #f1f35f;
    color: #000;
}
span.hp2 {
    background: #dfbe00;
    color: #000;
}
span.hp1 {
    background: #aa6000;
    color: #000;
}
span.hp0 {
    background: #b20000;
    color: #000;
}
span.inf { border-color: #00FF00 !important }
/* menu formatting */
ul.menu2 {
    display: none;
    position: absolute;
    width: 100px;
    z-index: 99;
}
ul.menu,
ul.menu ul,
ul.menu2,
ul.menu2 ul {
    opacity: 0.85;
filter: alpha(opacity=85);
    margin: 0px;
    padding: 0px;
    background: #3B5998;
    color: #efe;
    white-space: nowrap;
}
ul.menu,
ul.menu ul {
    opacity: 1;
filter: alpha(opacity=100);
    background-color: transparent;
}
ul.menu li { white-space: nowrap }
ul.menu li li,
ul.menu2 li {
    border-left: 1px solid #1D4088;
    border-right: 1px solid #1D4088;
}
ul.menu li li:first-child,
ul.menu2 li:first-child { border-top: 1px solid #1D4088 }
ul.menu li li:last-child,
ul.menu2 li:last-child { border-bottom: 1px solid #1D4088 }
ul.menu li,
ul.menu2 li {
    list-style-type: none;
    position: relative;
    padding: 0px;
    margin: 0px;
    z-index: 101;
}
ul.menu > li { opacity: 0.85;
filter: alpha(opacity=85); }
ul.menu li > ul {
    background: #3B5998;
    display: none;
    position: absolute;
    bottom: 0px;
    left: 125px;
}
ul.menu2 li > ul {
    opacity: 1;
filter: alpha(opacity=100);
    position: absolute;
    top: 0px;
    left: 99px;
    display: none;
}
ul.menu li > ul > li > ul {
    position: absolute;
    bottom: 0px;
    left: 60px;
}
ul.menu li:hover,
ul.menu2 li:hover {
    background: #1D4088;
    color: #bcb;
}
ul.menu li:hover > ul,
ul.menu2 li:hover > ul { display: block }
ul.menu input.m,
ul.menu2 input.m {
    background: transparent;
    border: 0px;
    padding: 0px;
    width: 100%;
    text-align: left;
    height: 22px;
}
ul.menu input.m:hover,
ul.menu2 input.m:hover { color: #3B5998 }
ul.menu2 li > ul,
ul.menu li > ul { width: 200px }
/* menu labels */
li.actionsLabel:before { content: "Possible Actions>" }
li.attackLabel:before { content: "Attack With>" }
li.searchLabel:before { content: "Search>" }
/* DEM request window
   ================================================== */
div.requestDiv {
    display: none;
    opacity: 0.9;
filter: alpha(opacity=90);
    background-color: #3B5998;
    position: absolute;
    left: 10%;
    top: 10%;
    z-index: 1000;
    padding: 10px;
    border: 4px solid #1D4088;
}
/* ===[ Request button ]=== */
div.requestDiv input { margin-top: 8px }
/* ===[ Target text ]=== */
span.target {
    white-space: nowrap;
    color: #f99;
}
span.target:hover,
div.gt a:hover { background: #1D4088 }
/* name tables */
div.gt table { width: 100%; }
/* activity titles */
#leastActive,
#mostActive {
    padding-left: 4px;
    background-image: none !important;
    background-color: #1D4088;
    border-bottom: 1px solid #1D4088;
}
#leastActive:after { content: "Least active characters" }
#mostActive:after { content: "Most active characters" }
div.gt div.carrotClosed:before {
    content: "> ";
    color: #000;
}
div.gt div.carrotOpen:before {
    content: "v ";
    color: #000;
}
/* *****************Bar Graph Formatting***************** */
/* stat bar table */
table.stattable,
table.stattable table,
table.statstable {
    width: 100%;
    border-spacing: 0px;
}
table.stattable td,
table.statstable td { padding: 0px }
/* graph BG colors */
table.stattable table,
td.iconCell { background-color: #555555 }
/* icon dimenisions */
div.staticons,
div.staticonbackground {
    width: 13px;
    height: 13px;
    border: 1px solid black;
}
div.staticons { position: absolute }
/* notch borders */
div.notchBorders {
    border-bottom: solid 1px black;
    border-right: solid 1px black;
    border-top: solid 1px black;
}
/* notch backgrounds */
div.barBackground {
    width: 100%;
    height: 7px;
}
/* item labels */
table.stattable span {
    position: relative;
    bottom: 5px;
    left: 9px;
    margin-right: -20px;
}
table.stattable span.highlight { color: #FF9999 }
table.stattable span {
    font-size: x-small;
    color: #fff;
    text-decoration: none;
    background: #555;
    border: 1px solid #000;
    padding: 0px 3px;
}
/* ===[ Stat icons & colors ]=== */
#HPtable div.staticons { background-image: url('./img/staticons/HPIcon.gif') }
#HPDeadtable div.staticons { background-image: url('./img/staticons/HPIconDead.gif') }
#HPInfectedtable div.staticons { background-image: url('./img/staticons/HPIconInfected.gif') }
#HPtable div.staticonbackground,
#HPtable div.barBackground,
#HPDeadtable div.staticonbackground,
#HPDeadtable div.barBackground,
#HPInfectedtable div.staticonbackground,
#HPInfectedtable div.barBackground { background-color: #CC0000 }
#APtable div.staticons { background-image: url('./img/staticons/APIcon.gif') }
#APtable div.staticonbackground,
#APtable div.barBackground { background-color: #00CC00 }
#XPtable div.staticons { background-image: url('./img/staticons/XPIcon.gif') }
#XPtable div.staticonbackground,
#XPtable div.barBackground { background-color: #0000CC }
#INVtable div.staticons { background-image: url('./img/staticons/INVIcon.gif') }
#INVtable div.staticonbackground,
#INVtable div.barBackground { background-color: #CCCC00 }
/* *****************Inventory formatting***************** */
/* inventory carrot    #invCarrot            { width: 18px; height: 34px; }
            p.gt                { position: relative; }
            p.gt > div            { float: right; margin-top: -34px; }
/*closed carrot     p.gt div.carrotClosed        { background-image: url('./img/inventory/carrotclosed.gif'); }
/*open carrot        p.gt div.carrotOpen        { background-image: url('./img/inventory/carrotopen.gif'); }
 */
/* general inventory */
table.inventory {
    background-color: #1D4088;
    padding: 0px;
    border-spacing: 1px;
}
/* full inventory */
#inventoryTable {
    position: absolute;
    z-index: 100;
    width: 331px;
    bottom: -20px;
    left: 295px;
    opacity: 0.9;
filter: alpha(opacity=90);
}
#inventoryTable    td {
    background-color: #3B5998;
    width: 32px;
    height: 32px;
}
#inventoryTable td.itotal {
    background-color: #1D4088 !important;
    text-align: right;
}
/* inventory items */
table.inventory input {
    background-color: #3B5998;
    border: 0px;
    background-repeat: no-repeat;
    width: 30px;
    height: 30px;
}
table.inventory input:hover { background-color: #1D4088 }
/* item cells */
td.item:hover { background-color: #3B5998 !important }
/* ammo counts */
table.inventory span.ammoCount {
    font-size: x-small;
    color: #fff;
    text-decoration: none;
    background: #555;
    border: 1px solid #000;
    padding: 0px 3px;
    position: absolute;
    right: -2px;
    bottom: -2px;
    z-index: 1;
}
/* item sub container */
table.inventory td > div > div { position: relative }
/* total space label */
table.inventory td > span { display: none }
table.inventory td > span:before { display: none }
/* ===[ Drop button & info ]=== */
#inventoryTable div:hover div,
#inventoryTable div:hover input.dropButton { display: block }
/* ===[ Item info ]=== */
#inventoryTable div.itemInfo {
    display: none;
    position: absolute;
    bottom: 179px;
    left: 295px;
    padding: 1px;
    width: 329px;
    background-color: #1D4088;
    z-index: 2;
}
#inventoryTable div.itemTitle {
    background-color: #3B5998;
    width: 327px;
    color: #000;
    padding-left: 2px;
    white-space: nowrap;
}
#inventoryTable div.itemDesc {
    padding-left: 5px;
    padding-right: 5px;
}
/* ===[ Item drop button ]=== */
input.dropButton { display: none }
#inventoryTable input.dropButton {
    position: absolute;
    background-color: transparent;
    background-image: url('./img/inventory/drop.gif');
    background-position: center center;
    background-repeat: no-repeat;
    width: 13px;
    height: 13px;
    right: -2px;
    top: -2px;
    z-index: 1;
}
#inventoryTable input.dropButton:hover { background-color: #AAA }
/* ===[ Pistol ]=== */
div.ib input.itemButton {
    background-image: url('./img/inventory/pistol.gif');
    width: 63px !important;
}
#inventoryTable div.ib div.itemTitle:before { content: "Pistol - 4% encumbrance" }
#inventoryTable div.ib div.itemDesc:before { content: "The pistol holds a maximum of 6 rounds and does 5 damage per shot. To fire the pistol mouse over the target's name and use the context menu." }
/* ===[ Shotgun ]=== */
div.is input.itemButton {
    background-image: url('./img/inventory/shotgun.gif');
    width: 63px !important;
}
#inventoryTable div.is div.itemTitle:before { content: "Shotgun - 6% encumbrance" }
#inventoryTable div.is div.itemDesc:before { content: "The shotgun holds a maximum of 2 shells and does 10 damage per shot. To fire the shotgun mouse over the target's name and use the context menu." }
/* ===[ Flare ]=== */
div.ic input.itemButton { background-image: url('./img/inventory/flaregun.gif') }
#inventoryTable div.ic div.itemTitle:before { content: "Flare Gun - 2% encumbrance" }
#inventoryTable div.ic div.itemDesc:before { content: "The flare gun is a single use item and does 15 damage on impact. To fire the flare gun mouse over the target's name and use the context menu." }
/* ===[ Syringe ]=== */
div.iz input.itemButton { background-image: url('./img/inventory/syringe.gif') }
#inventoryTable div.iz div.itemTitle:before { content: "Necrotech Revivification Syringe - 2% encumbrance" }
#inventoryTable div.iz div.itemDesc:before { content: "Using the Syringe will revive a standing zombie. 10 action points are required to use this item. To target a zombie use the 'zombie' context menu." }
/* DNA Extractor */
div.iw input.itemButton { background-image: url('./img/inventory/dnaextractor.gif') }
#inventoryTable div.iw div.itemTitle:before { content: "DNA Extractor - 4% encumbrance" }
#inventoryTable div.iw div.itemDesc:before { content: "When used the DNA Extractor will display the zombie's name and tag them for the NecroNet. If the zombie's cortext is damaged you will be warned not to revive. To target a zombie use the 'zombie' context menu." }
/* FAK */
div.ih input.itemButton { background-image: url('./img/inventory/medikit.gif') }
#inventoryTable div.ih div.itemTitle:before { content: "First Aid Kit - 2% encumbrance" }
#inventoryTable div.ih div.itemDesc:before { content: "Using this item will restore 5 hit points to any player, 10 hit points if you possess the First Aid skill and 15 if you have the Surgery skill and are currently in a powered hospital. Click to use on yourself. To target others use the user context menus." }
/* ===[ Clip ]=== */
div.ik input.itemButton { background-image: url('./img/inventory/pclip.gif') }
#inventoryTable div.ik div.itemTitle:before { content: "Pistol Clip - 2% encumbrance" }
#inventoryTable div.ik div.itemDesc:before { content: "The pistol clip contains 6 bullets. Click to reload a pistol." }
/* ===[ Shells ]=== */
div.ir input.itemButton { background-image: url('./img/inventory/sshell.gif') }
#inventoryTable div.ir div.itemTitle:before { content: "Shotgun Shell - 2% encumbrance" }
#inventoryTable div.ir div.itemDesc:before { content: "A single shotgun shell. Click to load it into a shotgun." }
/* ===[ Fire axe ]=== */
div.io input.itemButton { background-image: url('./img/inventory/fireaxe.gif') }
#inventoryTable div.io div.itemTitle:before { content: "Fire Axe - 6% encumbrance" }
#inventoryTable div.io div.itemDesc:before { content: "The fire axe does 3 points of damage on a successful hit. To hit with the fire axe mouse over the target's name and use the context menu." }
/* ===[ Crowbar ]=== */
div.id input.itemButton { background-image: url('./img/inventory/crowbar.gif') }
#inventoryTable div.id div.itemTitle:before { content: "Crowbar - 4% encumbrance" }
#inventoryTable div.id div.itemDesc:before { content: "The crowbar does 2 points of damage on a successful hit. Crowbars are twice as likely as other weapons to damage a barricade. To hit with the crowbar mouse over the target's name and use the context menu." }
/* ===[ Baseball Bat ]=== */
div.ie input.itemButton { background-image: url('./img/inventory/bat.gif') }
#inventoryTable div.ie div.itemTitle:before { content: "Baseball Bat" }
#inventoryTable div.ie div.itemDesc:before { content: "The base ball bat does 2 points of damage on a successful hit. To hit with the baseball bat mouse over the target's name and use the context menu." }
/* ===[ Length of Pipe ]=== */
div.ip input.itemButton { background-image: url('./img/inventory/pipe.gif') }
#inventoryTable div.ip div.itemTitle:before { content: "Length of Pipe" }
#inventoryTable div.ip div.itemDesc:before { content: "The pipe does 2 points of damage on a successful hit. To hit with the pipe mouse over the target's name and use the context menu." }
/* ===[ Kitchen Knife ]=== */
div.ig input.itemButton { background-image: url('./img/inventory/knife.gif') }
#inventoryTable div.ig div.itemTitle:before { content: "Kitchen Knife - 2% encumbrance" }
#inventoryTable div.ig div.itemDesc:before { content: "The knife does 2 points of damage on a successful hit. To hit with the knife mouse over the target's name and use the context menu." }
/* ===[ Flak Jacket ]=== */
div.if input.itemButton { background-image: url('./img/inventory/flak.gif') }
#inventoryTable div.if div.itemTitle:before { content: "Flak Jacket - 2% encumbrance" }
#inventoryTable div.if div.itemDesc:before { content: "This jacket grants 20 percent damage reduction against firearms. Activation is not required." }
/* GPS */
div.ia input.itemButton { background-image: url('./img/inventory/gps.gif') }
#inventoryTable div.ia div.itemTitle:before { content: "GPS Unit 2% encumbrance" }
#inventoryTable div.ia div.itemDesc:before { content: "Displays your current coordinates. Activation is not required." }
/* ===[ Cell phone ]=== */
div.ij input.itemButton { background-image: url('./img/inventory/phone.gif') }
#inventoryTable div.ij div.itemTitle:before { content: "Mobile Phone - 2% encumbrance" }
#inventoryTable div.ij div.itemDesc:before { content: "The mobile phone can be used to text messages others in your contact list provided they have a mobile phone as well, you are on their contact list, and the suburb you are in has an operating mobile phone mast." }
/* ===[ Generator ]=== */
div.iaa input.itemButton { background-image: url('./img/inventory/generator.gif') }
#inventoryTable div.iaa div.itemTitle:before { content: "Portable Generator - 20% encumbrance" }
#inventoryTable div.iaa div.itemDesc:before { content: "Used to provide power to buildings. This will enable mobile phone masts, NecroNet access and radio transmitters, increase search rates and allows surgery in hospitals. Click to set up in your current location." }
/* ===[ Fuel Can ]=== */
div.ii input.itemButton { background-image: url('./img/inventory/fuelcan.gif') }
#inventoryTable div.ii div.itemTitle:before { content: "Fuel Can - 10% encumbrance" }
#inventoryTable div.ii div.itemDesc:before { content: "This is used to fuel portable generators. Click to refuel an empty generator in your current location." }
/* ===[ Wire Cutters ]=== */
div.iq input.itemButton { background-image: url('./img/inventory/wirecutter.gif') }
#inventoryTable div.iq div.itemTitle:before { content: "Wire Cutters - 4% encumbrance" }
#inventoryTable div.iq div.itemDesc:before { content: "Formerly used to cut through wire fences, padlocks and chains. This item serves no current purpose." }
/* ===[ Spraycan ]=== */
div.ix input.itemButton { background-image: url('./img/inventory/spraycan.gif') }
#inventoryTable div.ix div.itemTitle:before { content: "Spray Can - 2% encumbrance" }
#inventoryTable div.ix div.itemDesc:before { content: "Leave graffiti in your current location for all others to see. To use this item enter text in the 'Graffiti' text area." }
/* ===[ Beer ]=== */
div.it input.itemButton { background-image: url('./img/inventory/beer.gif') }
#inventoryTable div.it div.itemTitle:before { content: "Bottle of Beer - 2% encumbrance" }
#inventoryTable div.it div.itemDesc:before { content: "Drink this to restore 1 hit point." }
/* ===[ Wine Bottle ]=== */
div.iu input.itemButton { background-image: url('./img/inventory/wine.gif') }
#inventoryTable div.iu div.itemTitle:before { content: "Bottle of Wine - 4% encumbrance" }
#inventoryTable div.iu div.itemDesc:before { content: "Drink this to restore 1 hit point." }
/* ===[ Book ]=== */
div.il input.itemButton { background-image: url('./img/inventory/book.gif') }
#inventoryTable div.il div.itemTitle:before { content: "Book" }
#inventoryTable div.il div.itemDesc:before { content: "Reading this book may provide you with new information to increase your experience." }
/* ===[ Poetry Book ]=== */
div.iy input.itemButton { background-image: url('./img/inventory/poetry.gif') }
#inventoryTable div.iy div.itemTitle:before { content: "Poetry Book" }
#inventoryTable div.iy div.itemDesc:before { content: "Gives a short piece of poetry, usually pertaining to apocalypse, death, zombies, etc." }
/* ===[ Newspaper ]=== */
div.in input.itemButton { background-image: url('./img/inventory/newspaper.gif') }
#inventoryTable div.in div.itemTitle:before { content: "Newspaper" }
#inventoryTable div.in div.itemDesc:before { content: "Gives a short news story to read, sometimes providing some back story on the city, NecroTech, and the zombie plague." }
/* ===[ Crucifix ]=== */
div.im input.itemButton { background-image: url('./img/inventory/crucifix.gif') }
#inventoryTable div.im div.itemTitle:before { content: "Crucifix" }
#inventoryTable div.im div.itemDesc:before { content: "This item is entirely useless." }
/* ===[ Radio Transmitter ]=== */
div.icc input.itemButton { background-image: url('./img/inventory/transmitter.gif') }
#inventoryTable div.icc div.itemTitle:before { content: "Radio Transmitter - 20% encumbrance" }
#inventoryTable div.icc div.itemDesc:before { content: "A radio transmitter used to broadcast messages to others. Click to place in your current location." }
/* ===[ Portable Radio ]=== */
div.ibb input.itemButton {
    background-image: url('./img/inventory/radio.gif');
    width: 162px !important;
}
#inventoryTable div.ibb div.itemTitle:before { content: "Portable Radio - 4% encumbrance" }
#inventoryTable div.ibb div.itemDesc:before { content: "A portable radio that can be tuned to receive local broadcasts between 26.00 and 29.00 MHz. Click to tune the radio to another frequency." }
/* ===[ Binoculars ]=== */
div.iff input.itemButton,
#binoculars { background-image: url('./img/inventory/binoculars.gif') }
#inventoryTable div.iff div.itemTitle:before { content: "Binoculars - 4% encumbrance" }
#inventoryTable div.iff div.itemDesc:before { content: "Used to see the suroundings from the roof of a tall building. To use the binoculars mouse over the icon on the map and select a direction." }
/* decorations sharing the default image I0-I79 !(I39=Skull)  */
#inventoryTable div.iI0 input.itemButton,
#inventoryTable div.iI1 input.itemButton,
#inventoryTable div.iI2 input.itemButton,
#inventoryTable div.iI3 input.itemButton,
#inventoryTable div.iI4 input.itemButton,
#inventoryTable div.iI5 input.itemButton,
#inventoryTable div.iI6 input.itemButton,
#inventoryTable div.iI7 input.itemButton,
#inventoryTable div.iI8 input.itemButton,
#inventoryTable div.iI9 input.itemButton,
#inventoryTable div.iI10 input.itemButton,
#inventoryTable div.iI11 input.itemButton,
#inventoryTable div.iI12 input.itemButton,
#inventoryTable div.iI13 input.itemButton,
#inventoryTable div.iI14 input.itemButton,
#inventoryTable div.iI15 input.itemButton,
#inventoryTable div.iI16 input.itemButton,
#inventoryTable div.iI17 input.itemButton,
#inventoryTable div.iI18 input.itemButton,
#inventoryTable div.iI19 input.itemButton,
#inventoryTable div.iI20 input.itemButton,
#inventoryTable div.iI21 input.itemButton,
#inventoryTable div.iI22 input.itemButton,
#inventoryTable div.iI23 input.itemButton,
#inventoryTable div.iI24 input.itemButton,
#inventoryTable div.iI25 input.itemButton,
#inventoryTable div.iI26 input.itemButton,
#inventoryTable div.iI27 input.itemButton,
#inventoryTable div.iI28 input.itemButton,
#inventoryTable div.iI29 input.itemButton,
#inventoryTable div.iI30 input.itemButton,
#inventoryTable div.iI31 input.itemButton,
#inventoryTable div.iI32 input.itemButton,
#inventoryTable div.iI33 input.itemButton,
#inventoryTable div.iI34 input.itemButton,
#inventoryTable div.iI35 input.itemButton,
#inventoryTable div.iI36 input.itemButton,
#inventoryTable div.iI37 input.itemButton,
#inventoryTable div.iI38 input.itemButton,
#inventoryTable div.iI40 input.itemButton,
#inventoryTable div.iI41 input.itemButton,
#inventoryTable div.iI42 input.itemButton,
#inventoryTable div.iI43 input.itemButton,
#inventoryTable div.iI44 input.itemButton,
#inventoryTable div.iI45 input.itemButton,
#inventoryTable div.iI46 input.itemButton,
#inventoryTable div.iI47 input.itemButton,
#inventoryTable div.iI48 input.itemButton,
#inventoryTable div.iI49 input.itemButton,
#inventoryTable div.iI50 input.itemButton,
#inventoryTable div.iI51 input.itemButton,
#inventoryTable div.iI52 input.itemButton,
#inventoryTable div.iI53 input.itemButton,
#inventoryTable div.iI54 input.itemButton,
#inventoryTable div.iI55 input.itemButton,
#inventoryTable div.iI56 input.itemButton,
#inventoryTable div.iI57 input.itemButton,
#inventoryTable div.iI58 input.itemButton,
#inventoryTable div.iI59 input.itemButton,
#inventoryTable div.iI60 input.itemButton,
#inventoryTable div.iI61 input.itemButton,
#inventoryTable div.iI62 input.itemButton,
#inventoryTable div.iI63 input.itemButton,
#inventoryTable div.iI64 input.itemButton,
#inventoryTable div.iI65 input.itemButton,
#inventoryTable div.iI66 input.itemButton,
#inventoryTable div.iI67 input.itemButton,
#inventoryTable div.iI68 input.itemButton,
#inventoryTable div.iI69 input.itemButton,
#inventoryTable div.iI70 input.itemButton,
#inventoryTable div.iI71 input.itemButton,
#inventoryTable div.iI72 input.itemButton,
#inventoryTable div.iI73 input.itemButton,
#inventoryTable div.iI74 input.itemButton,
#inventoryTable div.iI75 input.itemButton,
#inventoryTable div.iI76 input.itemButton,
#inventoryTable div.iI77 input.itemButton,
#inventoryTable div.iI78 input.itemButton,
#inventoryTable div.iI79 input.itemButton,
#museum-piece { background-image: url('./img/inventory/decoration.gif') }
/* *
 *    undiscovered (Items ending in zero)
 * */
/* unknown decoration */
#inventoryTable div.iI0 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI10 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI20 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI30 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI40 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI50 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI60 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI70 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
#inventoryTable div.iI0 div.itemDesc:before,
#inventoryTable div.iI10 div.itemDesc:before,
#inventoryTable div.iI20 div.itemDesc:before,
#inventoryTable div.iI30 div.itemDesc:before,
#inventoryTable div.iI40 div.itemDesc:before,
#inventoryTable div.iI50 div.itemDesc:before,
#inventoryTable div.iI60 div.itemDesc:before,
#inventoryTable div.iI70 div.itemDesc:before { content: "Museum pieces may be installed in buildings as a decoration." }
/* *
 *    undiscovered (Single Digit Items)
 *
   ================================================== */
/* unknown decoration */
#inventoryTable div.iI1 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI2 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI3 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI4 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI5 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI6 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI7 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI8 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI9 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
#inventoryTable div.iI1 div.itemDesc:before,
#inventoryTable div.iI2 div.itemDesc:before,
#inventoryTable div.iI3 div.itemDesc:before,
#inventoryTable div.iI4 div.itemDesc:before,
#inventoryTable div.iI5 div.itemDesc:before,
#inventoryTable div.iI6 div.itemDesc:before,
#inventoryTable div.iI7 div.itemDesc:before,
#inventoryTable div.iI8 div.itemDesc:before,
#inventoryTable div.iI9 div.itemDesc:before { content: "Museum pieces may be installed in buildings as a decoration." }
/* *
 *    Stuffed animals
 *

    1. Stuffed alligator    [I11]
    2. Stuffed bear            [I15]
    3. Stuffed crocodile    [I12]
    4. Stuffed eagle        [I16]
    5. Stuffed fish            [I18]
    6. Stuffed lion head    [I13]
    7. Stuffed monkey            ?[I14]?
    8. Stuffed moose head    [I19]
    9. Stuffed tiger head    [I17]

 * */
/* stuffed alligator */
#inventoryTable div.iI11 div.itemTitle:before { content: "stuffed alligator - 20% encumbrance" }
/* stuffed crocodile */
#inventoryTable div.iI12 div.itemTitle:before { content: "Stuffed crocodile - 20% encumbrance" }
/* stuffed lion head */
#inventoryTable div.iI13 div.itemTitle:before { content: "Stuffed lion head - 20% encumbrance" }
/* ===[ Stuffed monkey ]=== */
#inventoryTable div.iI14 div.itemTitle:before { content: "Stuffed monkey - 20% encumbrance" }
/* stuffed bear */
#inventoryTable div.iI15 div.itemTitle:before { content: "Stuffed bear - 20% encumbrance" }
/* stuffed eagle */
#inventoryTable div.iI16 div.itemTitle:before { content: "Stuffed eagle - 20% encumbrance" }
/* stuffed tiger head */
#inventoryTable div.iI17 div.itemTitle:before { content: "Stuffed tiger head - 20% encumbrance" }
/* stuffed fish */
#inventoryTable div.iI18 div.itemTitle:before { content: "Stuffed fish - 20% encumbrance" }
/* stuffed moose head */
#inventoryTable div.iI19 div.itemTitle:before { content: "Stuffed moose head - 20% encumbrance" }
#inventoryTable div.iI11 div.itemDesc:before,
#inventoryTable div.iI12 div.itemDesc:before,
#inventoryTable div.iI13 div.itemDesc:before,
#inventoryTable div.iI14 div.itemDesc:before,
#inventoryTable div.iI15 div.itemDesc:before,
#inventoryTable div.iI16 div.itemDesc:before,
#inventoryTable div.iI17 div.itemDesc:before,
#inventoryTable div.iI18 div.itemDesc:before,
#inventoryTable div.iI19 div.itemDesc:before { content: "Stuffed animals may be installed in buildings as a decoration." }
/* *
 *    Sculptures
 *

    1. African sculpture        [I25]
    2. Conceptual sculpture        [I27]
    3. Cracked sculpture        [I28]
    4. Cubist sculpture            [I21]
    5. European sculpture        [I24]
    6. Headless statue            [I29]
    7. Impressionist sculpture     [I23]

    0. Unknown/Unused            [I22]
    0. Unknown/Unused            [I26]

 * */
/* cubist sculpture */
#inventoryTable div.iI21 div.itemTitle:before { content: "Cubist sculpture - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI22 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* impressionist sculpture */
#inventoryTable div.iI23 div.itemTitle:before { content: "Impressionist sculpture - 20% encumbrance" }
/* ===[ European sculpture ]=== */
#inventoryTable div.iI24 div.itemTitle:before { content: "European sculpture - 20% encumbrance" }
/* ===[ African sculpture ]=== */
#inventoryTable div.iI25 div.itemTitle:before { content: "African sculpture - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI26 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* conceptual sculpture */
#inventoryTable div.iI27 div.itemTitle:before { content: "Conceptual sculpture - 20% encumbrance" }
/* cracked sculpture */
#inventoryTable div.iI28 div.itemTitle:before { content: "Cracked sculpture - 20% encumbrance" }
/* headless statue */
#inventoryTable div.iI29 div.itemTitle:before { content: "Headless statue - 20% encumbrance" }
#inventoryTable div.iI21 div.itemDesc:before,
#inventoryTable div.iI22 div.itemDesc:before,
#inventoryTable div.iI23 div.itemDesc:before,
#inventoryTable div.iI24 div.itemDesc:before,
#inventoryTable div.iI25 div.itemDesc:before,
#inventoryTable div.iI26 div.itemDesc:before,
#inventoryTable div.iI27 div.itemDesc:before,
#inventoryTable div.iI28 div.itemDesc:before,
#inventoryTable div.iI29 div.itemDesc:before { content: "Sculptures may be installed in buildings as a decoration." }
/* *
 *    Skeletons
 *

    1. Bird Skeleton    [I31]
    2. Fish Skeleton    [I34]
    3. Human Skeleton    [I32]
    4. Lizard Skeleton    [I35]
    5. Monkey Skeleton    [I33]
    6. Skull            [I39]

    0. Unknown/Unused    [I36]
    0. Unknown/Unused    [I37]
    0. Unknown/Unused    [I38]
 * */
/* bird skeleton */
#inventoryTable div.iI31 div.itemTitle:before { content: "Bird skeleton - 20% encumbrance" }
/* human skeleton */
#inventoryTable div.iI32 div.itemTitle:before { content: "Human skeleton - 20% encumbrance" }
/* monkey skeleton */
#inventoryTable div.iI33 div.itemTitle:before { content: "Monkey skeleton - 20% encumbrance" }
/* fish skeleton */
#inventoryTable div.iI34 div.itemTitle:before { content: "Fish Skeleton - 20% encumbrance" }
/* lizard skeleton */
#inventoryTable div.iI35 div.itemTitle:before { content: "Lizard Skeleton - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI36 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI37 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI38 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
#inventoryTable div.iI31 div.itemDesc:before,
#inventoryTable div.iI32 div.itemDesc:before,
#inventoryTable div.iI33 div.itemDesc:before,
#inventoryTable div.iI34 div.itemDesc:before,
#inventoryTable div.iI35 div.itemDesc:before,
#inventoryTable div.iI36 div.itemDesc:before,
#inventoryTable div.iI37 div.itemDesc:before,
#inventoryTable div.iI38 div.itemDesc:before { content: "Skeletons may be installed in buildings as a decoration." }
/* skull */
#inventoryTable div.iI39 input.itemButton { background-image: url('./img/inventory/skull.gif') }
#inventoryTable div.iI39 div.itemTitle:before { content: "Skull - 6% encumbrance" }
#inventoryTable div.iI39 div.itemDesc:before { content: "Skulls are the lightest decorative item found in Malton and may be installed in buildings as a thought provoking source of inspiration." }
/* skull */
/* *
 *    Tapestries
 *

   1. Dark tapestry            [I45]
   2. Faded tapestry        [I44]
   3. French tapestry        [I42]
   4. Greek tapestry        [I41]
   5. Historical tapestry    [I48]
   6. Mediaeval tapestry    [I46]
   7. Mouldering tapestry    [I43]
   8. Print of a tapestry        [I00]
   9. Torn tapestry                [I00]

 * */
/* ===[ Greek tapestry ]=== */
#inventoryTable div.iI41 div.itemTitle:before { content: "Greek tapestry - 20% encumbrance" }
/* ===[ French tapestry ]=== */
#inventoryTable div.iI42 div.itemTitle:before { content: "French tapestry - 20% encumbrance" }
/* mouldering tapestry */
#inventoryTable div.iI43 div.itemTitle:before { content: "Mouldering tapestry - 20% encumbrance" }
/* faded tapestry */
#inventoryTable div.iI44 div.itemTitle:before { content: "Faded tapestry - 20% encumbrance" }
/* dark tapestry */
#inventoryTable div.iI45 div.itemTitle:before { content: "Dark tapestry - 20% encumbrance" }
/* mediaeval tapestry */
#inventoryTable div.iI46 div.itemTitle:before { content: "Mediaeval tapestry - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI47 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* historical tapestry */
#inventoryTable div.iI48 div.itemTitle:before { content: "Historical tapestry - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI49 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
#inventoryTable div.iI41 div.itemDesc:before,
#inventoryTable div.iI42 div.itemDesc:before,
#inventoryTable div.iI43 div.itemDesc:before,
#inventoryTable div.iI44 div.itemDesc:before,
#inventoryTable div.iI45 div.itemDesc:before,
#inventoryTable div.iI46 div.itemDesc:before,
#inventoryTable div.iI47 div.itemDesc:before,
#inventoryTable div.iI48 div.itemDesc:before,
#inventoryTable div.iI49 div.itemDesc:before { content: "Tapestries may be installed in buildings as a decoration." }
/* *
 *    Pottery
 *

    1. Clay figurine        [I57]
    2. Cremation urn            [I00]
    3. Earthenware vase            [I00]
    4. Grecian urn            [I51]
    5. Ming vase            [I55]
    6. Terracotta statue        [I00]
    7. Terracotta vase        [I52]

    0. Unknown/Unused        [I00]
    0. Unknown/Unused        [I00]

 Grecian urn
 Ming vase
 * */
/* ===[ Grecian urn ]=== */
#inventoryTable div.iI51 div.itemTitle:before { content: "Grecian urn - 20% encumbrance" }
/* terracotta vase */
#inventoryTable div.iI52 div.itemTitle:before { content: "Terracotta vase - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI53 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI54 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* ===[ Ming vase ]=== */
#inventoryTable div.iI55 div.itemTitle:before { content: "Ming vase - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI56 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* clay figurine */
#inventoryTable div.iI57 div.itemTitle:before { content: "Clay figurine - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI58 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI59 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
#inventoryTable div.iI51 div.itemDesc:before,
#inventoryTable div.iI52 div.itemDesc:before,
#inventoryTable div.iI53 div.itemDesc:before,
#inventoryTable div.iI54 div.itemDesc:before,
#inventoryTable div.iI55 div.itemDesc:before,
#inventoryTable div.iI56 div.itemDesc:before,
#inventoryTable div.iI57 div.itemDesc:before,
#inventoryTable div.iI58 div.itemDesc:before,
#inventoryTable div.iI59 div.itemDesc:before { content: "Pottery may be installed in buildings as a decoration." }
/* *
 *    Paintings
 *

    1. Abstract painting        [I62]
    2. African painting            [I65]
    3. Conceptual painting        [I67]
    4. Contemporary painting    [I66]
    5. Cubist painting            [I61]
    6. European painting        [I64]
    7. Fire-damaged painting    [I68]
    8. Torn painting                ?[I69]?

    0. Unknown/Unused            [I63]

 * */
/* cubist painting */
#inventoryTable div.iI61 div.itemTitle:before { content: "Cubist painting - 20% encumbrance" }
/* abstract painting */
#inventoryTable div.iI62 div.itemTitle:before { content: "Abstract painting - 20% encumbrance" }
/* ===[ Contemporary painting ]=== */
#inventoryTable div.iI63 div.itemTitle:before { content: "Contemporary painting - 20% encumbrance" }
/* ===[ European painting ]=== */
#inventoryTable div.iI64 div.itemTitle:before { content: "European painting - 20% encumbrance" }
/* ===[ African painting ]=== */
#inventoryTable div.iI65 div.itemTitle:before { content: "African painting - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI66 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* conceptual painting */
#inventoryTable div.iI67 div.itemTitle:before { content: "Conceptual painting - 20% encumbrance" }
/* fire-damaged painting */
#inventoryTable div.iI68 div.itemTitle:before { content: "Fire-damaged painting - 20% encumbrance" }
/* ===[ Torn painting ]=== */
#inventoryTable div.iI69 div.itemTitle:before { content: "Torn painting - 20% encumbrance" }
#inventoryTable div.iI61 div.itemDesc:before,
#inventoryTable div.iI62 div.itemDesc:before,
#inventoryTable div.iI63 div.itemDesc:before,
#inventoryTable div.iI64 div.itemDesc:before,
#inventoryTable div.iI65 div.itemDesc:before,
#inventoryTable div.iI66 div.itemDesc:before,
#inventoryTable div.iI67 div.itemDesc:before,
#inventoryTable div.iI68 div.itemDesc:before,
#inventoryTable div.iI69 div.itemDesc:before { content: "Paintings may be installed in buildings as a decoration." }
/* *
 *    Glass
 *

    1. Antique mirror            [I74]
    2. Blown-glass sculpture    [I75]
    3. Glass bowl                [I72]
    4. Glass globe                [I76]
    5. Glass statue                [I73]
    6. Glass table                    ?[I77]?
    7. Glass vase                [I71]

    0. Unknown/Unused            [I78]
    0. Unknown/Unused            [I79]
 * */
/* glass vase */
#inventoryTable div.iI71 div.itemTitle:before { content: "Glass vase - 20% encumbrance" }
/* glass bowl */
#inventoryTable div.iI72 div.itemTitle:before { content: "Glass bowl - 20% encumbrance" }
/* glass statue */
#inventoryTable div.iI73 div.itemTitle:before { content: "Glass statue - 20% encumbrance" }
/* ===[ Antique mirror ]=== */
#inventoryTable div.iI74 div.itemTitle:before { content: "Antique mirror - 20% encumbrance" }
/* blown-glass sculpture */
#inventoryTable div.iI75 div.itemTitle:before { content: "Blown-glass sculpture - 20% encumbrance" }
/* glass globe */
#inventoryTable div.iI76 div.itemTitle:before { content: "Glass globe - 20% encumbrance" }
/* glass table */
#inventoryTable div.iI77 div.itemTitle:before { content: "Glass table - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI78 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
/* unknown decoration */
#inventoryTable div.iI79 div.itemTitle:before { content: "Museum piece - 20% encumbrance" }
#inventoryTable div.iI71 div.itemDesc:before,
#inventoryTable div.iI72 div.itemDesc:before,
#inventoryTable div.iI73 div.itemDesc:before,
#inventoryTable div.iI74 div.itemDesc:before,
#inventoryTable div.iI75 div.itemDesc:before,
#inventoryTable div.iI76 div.itemDesc:before,
#inventoryTable div.iI77 div.itemDesc:before,
#inventoryTable div.iI78 div.itemDesc:before,
#inventoryTable div.iI79 div.itemDesc:before { content: "Glass items may be installed in buildings as a decoration." }
/* *
 *    Melee Weapons
 *
    Pool Cue        [D1]
    Cricket Bat        [D2]
    Fencing Foil    [D3]
    Ski Pole        [D4]
    Tennis Racket    [D5]
    Hockey Stick    [D6]
    Golf Club        [D7]
 * */
/* ===[ Pool Cue ]=== */
#inventoryTable div.iD1 input.itemButton { background-image: url('./img/inventory/melee.gif') }
#inventoryTable div.iD1 div.itemTitle:before { content: "Pool Cue - 4% encumbrance" }
#inventoryTable div.iD1 div.itemDesc:before { content: "The pool cue does 2 points of damage on a successful hit. It may splinters and breaks after a few uses. To hit with the fire axe mouse over the target's name and use the context menu." }
/* ===[ Cricket Bat ]=== */
#inventoryTable div.iD2 input.itemButton { background-image: url('./img/inventory/melee.gif') }
#inventoryTable div.iD2 div.itemTitle:before { content: "Cricket Bat - 4% encumbrance" }
#inventoryTable div.iD2 div.itemDesc:before { content: "The cricket bat does 3 points of damage on a successful hit. To hit with the cricket bat mouse over the target's name and use the context menu." }
/* ===[ Fencing Foil ]=== */
#inventoryTable div.iD3 input.itemButton { background-image: url('./img/inventory/melee.gif') }
#inventoryTable div.iD3 div.itemTitle:before { content: "Fencing Foil - 4% encumbrance" }
#inventoryTable div.iD3 div.itemDesc:before { content: "The fencing foil does 2 points of damage on a successful hit. To hit with the fencing foil mouse over the target's name and use the context menu." }
/* ===[ Ski Pole ]=== */
#inventoryTable div.iD4 input.itemButton { background-image: url('./img/inventory/melee.gif') }
#inventoryTable div.iD4 div.itemTitle:before { content: "Ski Pole - 4% encumbrance" }
#inventoryTable div.iD4 div.itemDesc:before { content: "The ski pole does 2 points of damage on a successful hit. To hit with the ski pole mouse over the target's name and use the context menu." }
/* ===[ Tennis Racket ]=== */
#inventoryTable div.iD5 input.itemButton { background-image: url('./img/inventory/melee.gif') }
#inventoryTable div.iD5 div.itemTitle:before { content: "Tennis Racket - 4% encumbrance" }
#inventoryTable div.iD5 div.itemDesc:before { content: "The tennis racket does 3 points of damage on a successful hit. To hit with the tennis racket mouse over the target's name and use the context menu." }
/* ===[ Hockey Stick ]=== */
#inventoryTable div.iD6 input.itemButton { background-image: url('./img/inventory/melee.gif') }
#inventoryTable div.iD6 div.itemTitle:before { content: "Hockey Stick - 4% encumbrance" }
#inventoryTable div.iD6 div.itemDesc:before { content: "The hockey stick does 2 points of damage on a successful hit. To hit with the hockey stick mouse over the target's name and use the context menu." }
/* ===[ Golf Club ]=== */
#inventoryTable div.iD7 input.itemButton { background-image: url('./img/inventory/melee.gif') }
#inventoryTable div.iD7 div.itemTitle:before { content: "Golf Club - 4% encumbrance" }
#inventoryTable div.iD7 div.itemDesc:before { content: "The golf club does 2 points of damage on a successful hit. To hit with the golf club mouse over the target's name and use the context menu." }
/* ===[ Toolbox ]=== */
#inventoryTable div.iJ1 input.itemButton { background-image: url('./img/inventory/toolbox.gif') }
#inventoryTable div.iJ1 div.itemTitle:before { content: "Toolbox - 16% encumbrance" }
#inventoryTable div.iJ1 div.itemDesc:before { content: "Used by survivors with the construction skill to repair damaged generators and radio transmitters. A toolbox is also required to rebuild a ruined building. Repairing a radio transmitter, a generator or a ruined building takes 1 AP, gives 1 XP and doesn't use up the toolbox." }
#binoculars {
    position: absolute;
    width: 30px;
    height: 30px;
}
#binoculars:hover table { display: block }
#binoculars table {
    display: none;
    position: absolute;
    left: -11px;
    top: -11px;
    border-spacing: 0px;
    padding: 0px;
}
#binoculars td {
    border: 1px solid #1D4088;
    background-color: #1D4088;
}
#binoculars tr + tr td + td { background-color: transparent }
#binoculars tr + tr + tr td,
#binoculars tr td + td + td { background-color: #1D4088 }
#binoculars input {
    background-color: transparent;
    margin: -1px;
    width: 15px;
    height: 15px;
    border: 0px;
}
#binoculars input:hover { background-color: #3B5998 }
input.binocularDnw { background-image: url('./img/inventory/arrowNW.gif') }
input.binocularDn { background-image: url('./img/inventory/arrowN.gif') }
input.binocularDne { background-image: url('./img/inventory/arrowNE.gif') }
input.binocularDw { background-image: url('./img/inventory/arrowW.gif') }
input.binocularDe { background-image: url('./img/inventory/arrowE.gif') }
input.binocularDsw { background-image: url('./img/inventory/arrowSW.gif') }
input.binocularDs { background-image: url('./img/inventory/arrowS.gif') }
input.binocularDse { background-image: url('./img/inventory/arrowSE.gif') }
</style>