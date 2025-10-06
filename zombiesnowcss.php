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
td.c0 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s0.gif') }
td.c1 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s1.gif') }
td.c2 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s2.gif') }
td.c3 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s3.gif') }
td.c4 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s4.gif') }
td.c5 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s5.gif') }
td.c6 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s6.gif') }
td.c7 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s7.gif') }
td.c8 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s8.gif') }
td.c8b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s8b.gif') }
td.c8c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s8c.gif') }
td.c8d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s8d.gif') }
td.c9 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s9.gif') }
td.c9b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s9b.gif') }
td.c9c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s9c.gif') }
td.c9d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s9d.gif') }
td.c10 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s10.gif') }
td.c10b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s10b.gif') }
td.c10c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s10c.gif') }
td.c10d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s10d.gif') }
td.c11 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s11.gif') }
td.c11b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s11b.gif') }
td.c11c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s11c.gif') }
td.c11d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s11d.gif') }
td.c12 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s12.gif') }
td.c12b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s12b.gif') }
td.c12c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s12c.gif') }
td.c12d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s12d.gif') }
td.c13 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s13.gif') }
td.c14 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s14.gif') }
td.c15 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s15.gif') }
td.c16 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s16.gif') }
td.c17 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s17.gif') }
td.c18 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s18.gif') }
td.c19 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s19.gif') }
td.c20 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s20.gif') }
td.c21 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s21.gif') }
td.c22 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s22.gif') }
td.c23 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s23.gif') }
td.c24 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s24.gif') }
td.c25 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s25.gif') }
td.c26 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s26.gif') }
td.c27 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s27.gif') }
td.c28 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s28.gif') }
td.c29 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s29.gif') }
td.c30 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s30.gif') }
td.c31 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s31.gif') }
td.c32 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s32.gif') }
td.c33 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s33.gif') }
td.c34 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34.gif') }
td.c34b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34b.gif') }
td.c34c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34c.gif') }
td.c34d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34d.gif') }
td.c34e { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34e.gif') }
td.c34f { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34f.gif') }
td.c34g { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34g.gif') }
td.c34h { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34h.gif') }
td.c34i { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34i.gif') }
td.c35 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34.gif') }
td.c35b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34b.gif') }
td.c35c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34c.gif') }
td.c35d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34d.gif') }
td.c35e { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34e.gif') }
td.c35f { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34f.gif') }
td.c35g { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34g.gif') }
td.c35h { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34h.gif') }
td.c35i { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34i.gif') }
td.c36 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34.gif') }
td.c36b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34b.gif') }
td.c36c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34c.gif') }
td.c36d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34d.gif') }
td.c36e { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34e.gif') }
td.c36f { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34f.gif') }
td.c36g { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34g.gif') }
td.c36h { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34h.gif') }
td.c36i { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34i.gif') }
td.c37 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34.gif') }
td.c37b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34b.gif') }
td.c37c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34c.gif') }
td.c37d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34d.gif') }
td.c37e { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34e.gif') }
td.c37f { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34f.gif') }
td.c37g { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34g.gif') }
td.c37h { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34h.gif') }
td.c37i { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34i.gif') }
td.c38 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34.gif') }
td.c38b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34b.gif') }
td.c38c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34c.gif') }
td.c38d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34d.gif') }
td.c38e { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34e.gif') }
td.c38f { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34f.gif') }
td.c38g { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34g.gif') }
td.c38h { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34h.gif') }
td.c38i { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34i.gif') }
td.c39 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34.gif') }
td.c39b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34b.gif') }
td.c39c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34c.gif') }
td.c39d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34d.gif') }
td.c39e { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34e.gif') }
td.c39f { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34f.gif') }
td.c39g { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34g.gif') }
td.c39h { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34h.gif') }
td.c39i { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34i.gif') }
td.c40 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34.gif') }
td.c40b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34b.gif') }
td.c40c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34c.gif') }
td.c40d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34d.gif') }
td.c40e { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34e.gif') }
td.c40f { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34f.gif') }
td.c40g { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34g.gif') }
td.c40h { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34h.gif') }
td.c40i { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34i.gif') }
td.c41 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34.gif') }
td.c41b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34b.gif') }
td.c41c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34c.gif') }
td.c41d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34d.gif') }
td.c41e { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34e.gif') }
td.c41f { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34f.gif') }
td.c41g { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34g.gif') }
td.c41h { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34h.gif') }
td.c41i { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s34i.gif') }
td.c42 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s42.gif') }
td.c42b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s42b.gif') }
td.c42c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s42c.gif') }
td.c42d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s42d.gif') }
td.c42e { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s42e.gif') }
td.c42f { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s42f.gif') }
td.c42g { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s42g.gif') }
td.c42h { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s42h.gif') }
td.c42i { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s42i.gif') }
td.c42j { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s42j.gif') }
td.c42k { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s42k.gif') }
td.c42l { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s42l.gif') }
td.c42m { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s42m.gif') }
td.c42n { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s42n.gif') }
td.c42o { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s42o.gif') }
td.c43 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s43.gif') }
td.c43b { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s43b.gif') }
td.c43c { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s43c.gif') }
td.c43d { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s43d.gif') }
td.c44 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s44.gif') }
td.c45 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s45.gif') }
td.c46 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s46.gif') }
td.c47 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s47.gif') }
td.c48 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s48.gif') }
td.c49 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s49.gif') }
td.c50 { background-image: url('http://www.cursedtower.com/zombie/img/buildings/building_s50.gif') }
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