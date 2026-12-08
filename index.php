<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Bird Weather</title>
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black">
<meta name="apple-mobile-web-app-title" content="Bird Weather">
<link rel="apple-touch-icon" sizes="152x152" href="icon-152.png">
<link rel="apple-touch-icon" sizes="180x180" href="icon-180.png">
<style>
:root{--bg:hsl(140,35%,8%);--card:hsl(140,30%,13%);--line:hsl(140,25%,21%);--acc:hsl(140,60%,62%);--txt:#eef2ea;--mut:#8fa093}
*{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%;overflow:hidden;background:var(--bg);color:var(--txt);font-family:-apple-system,Helvetica,Arial,sans-serif;-webkit-text-size-adjust:100%;transition:background-color 1.5s}
#app{position:fixed;top:0;left:0;right:0;bottom:0;display:flex;flex-direction:column;padding:8px 10px;transition:opacity 2s}
body.dim #app{opacity:.45}
#top{height:34px;display:flex;align-items:center;flex:none}
#brand{font-family:Georgia,serif;font-size:20px;letter-spacing:3px;color:var(--acc);transition:color 1.5s;white-space:nowrap}
#info{margin-left:16px;font-size:13px;color:var(--mut);white-space:nowrap}
#info b{color:var(--txt);font-weight:600}
#sp{flex:1}
#sensor{font-size:11.5px;color:var(--mut);margin-right:12px;white-space:nowrap}
#sensor b{color:var(--txt);font-weight:600}
#sensor span{margin-left:10px}
#blisten{display:inline-block;font-size:11px;border:1px solid #8a8a8a;color:#8a8a8a;border-radius:12px;padding:3px 10px 3px 8px;white-space:nowrap}
#blisten i{display:inline-block;width:8px;height:8px;border-radius:4px;background:#8a8a8a;margin-right:6px}
#blisten.ok{border-color:#4fa36a;color:#4fa36a}#blisten.ok i{background:#4fa36a;-webkit-animation:breathe 3.2s ease-in-out infinite;animation:breathe 3.2s ease-in-out infinite}
#blisten.warn{border-color:#e5b062;color:#e5b062}#blisten.warn i{background:#e5b062;-webkit-animation:breathe 3.2s ease-in-out infinite;animation:breathe 3.2s ease-in-out infinite}
#blisten.bad{border-color:#d0524a;color:#d0524a}#blisten.bad i{background:#d0524a}
@-webkit-keyframes breathe{0%,100%{opacity:.3;-webkit-transform:scale(.75)}50%{opacity:1;-webkit-transform:scale(1.2)}}
@keyframes breathe{0%,100%{opacity:.3;transform:scale(.75)}50%{opacity:1;transform:scale(1.2)}}
#hname,#rname{cursor:pointer}
#pirst{margin-top:10px;font-size:12px;color:var(--mut);display:flex;align-items:center}
#pirst span{flex:1}
#pirst button{font-size:11.5px;color:var(--txt);background:none;border:1px solid var(--line);border-radius:12px;padding:4px 12px;margin-left:8px;cursor:pointer;-webkit-appearance:none;font-family:inherit}
#pirst button.go{border-color:#d0524a;color:#d0524a}
.hbtn{font-size:11px;color:var(--mut);background:none;border:1px solid var(--line);border-radius:12px;padding:3px 10px;margin-right:7px;cursor:pointer;-webkit-appearance:none;font-family:inherit}
.hbtn.on{background:var(--acc);color:#10170f;border-color:var(--acc)}
#info{overflow:hidden;text-overflow:ellipsis;min-width:0}
#top>*{flex:none}#top #info{flex:0 1 auto}
#tiles{display:flex;flex:none;height:62px;margin:2px 0 8px}
.tile{flex:1;min-width:0;background:var(--card);border-radius:10px;padding:7px 9px;margin-right:6px;transition:background-color 1.5s}
.tile:last-child{margin-right:0}
.tl{font-size:9.5px;color:var(--mut);text-transform:uppercase;letter-spacing:1px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.tv{font-size:22px;font-weight:600;line-height:1.2;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:var(--acc);transition:color 1.5s}
.tv.t{font-size:14px;line-height:1.6}
.ts{font-size:10px;color:var(--mut);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
#main{flex:1;display:flex;min-height:0}
.box{background:var(--card);border-radius:12px;transition:background-color 1.5s;min-height:0}
#hero{width:38%;flex:none;display:flex;flex-direction:column;overflow:hidden;margin-right:8px}
#hphoto{flex:1;min-height:150px}
.pbox{position:relative;overflow:hidden;background:#0004;cursor:pointer}
.pbox .bg{position:absolute;top:-24px;left:-24px;right:-24px;bottom:-24px;background-size:cover;background-position:center;-webkit-filter:blur(18px) brightness(.55);filter:blur(18px) brightness(.55)}
.pbox img.ph{position:relative;display:block;width:100%;height:100%;object-fit:contain}
#hrib{position:absolute;left:8px;top:8px;right:8px}
.rib{display:inline-block;font-size:10px;font-weight:700;letter-spacing:1px;padding:3px 7px;border-radius:5px;margin:0 4px 4px 0;color:#10170f}
.rib.new,.tag.new{background:#6fcf8a}.rib.return,.tag.return{background:#e5b062}.rib.season,.tag.season{background:#7fc0d6}
.rib.rare,.tag.rare{background:#c9b6e8}
.rib.day{background:#f0d27a}.rib.reg{background:#c9b6e8}
#hcredit{position:absolute;right:6px;bottom:4px;font-size:8.5px;color:#fffa;text-shadow:0 0 3px #000}
#hbody{padding:10px 13px 11px;flex:none}
#hname{font-family:Georgia,serif;font-size:27px;line-height:1.1}
#hsci{font-size:12.5px;font-style:italic;color:var(--mut);margin-top:2px}
#hmeta{font-size:12px;color:var(--mut);margin-top:5px}
#hmeta b{color:var(--acc)}
#hrow{display:flex;align-items:center;margin-top:9px}
#play{width:42px;height:42px;border-radius:21px;border:0;background:var(--acc);color:#10170f;font-size:15px;flex:none;margin-right:10px;-webkit-appearance:none}
#spec{height:54px;flex:1;min-width:0;object-fit:fill;border-radius:5px;background:#0003}
.fact{font-size:11.5px;line-height:1.34;color:#cdd6c8;margin-top:5px}
#hfact{margin-top:9px;height:62px;display:-webkit-box;-webkit-box-orient:vertical;-webkit-line-clamp:4;overflow:hidden}
#right{flex:1;min-width:0;display:flex;flex-direction:column}
#rot{flex:1;display:flex;overflow:hidden}
#rbird{flex:1;min-width:0;display:flex;flex-direction:column;padding:9px 11px}
.hd{display:flex;align-items:center;font-size:10px;color:var(--mut);text-transform:uppercase;letter-spacing:1.5px;height:16px;flex:none;margin-bottom:5px}
.hd i{flex:1}
.hd em{font-style:normal;text-transform:none;letter-spacing:0;margin-left:8px;color:var(--mut)}
#rphoto{flex:1;min-height:70px;border-radius:9px}
#rcount{cursor:pointer}
#rhead{flex:none;display:flex;align-items:center;margin-top:7px}
#rname{font-family:Georgia,serif;font-size:19px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-right:8px}
.tag{display:inline-block;font-size:9px;font-weight:700;letter-spacing:.8px;padding:2px 6px;border-radius:4px;color:#10170f;background:#9aa89c;text-transform:uppercase;white-space:nowrap}
.tag.today{background:var(--line);color:var(--txt)}
#rfacts{flex:none;height:100px;overflow-y:auto;-webkit-overflow-scrolling:touch}
#rside{width:212px;flex:none;border-left:1px solid var(--line);display:flex;flex-direction:column;min-height:0}
#rsA{flex:0 1 auto;max-height:46%;display:flex;flex-direction:column;min-height:0;border-bottom:1px solid var(--line)}
#rsB{flex:1;display:flex;flex-direction:column;min-height:0}
.rl{flex:1 1 auto;overflow-y:auto;-webkit-overflow-scrolling:touch;position:relative;min-height:0}
#rsA .sec,#rsB .sec{flex:none;background:var(--card)}
#rconf{margin-left:7px;font-size:10px;color:var(--acc);white-space:nowrap}
#cnum{font-size:10px;color:var(--mut);margin-right:8px;flex:none}
.sec{font-size:9px;color:var(--mut);text-transform:uppercase;letter-spacing:1.4px;padding:6px 10px 3px}
.ri{display:flex;align-items:center;height:25px;padding:0 10px;font-size:12px;cursor:pointer}
.ri i{width:7px;height:7px;border-radius:4px;background:var(--line);margin-right:7px;flex:none}
.ri.new i{background:#6fcf8a}.ri.return i{background:#e5b062}.ri.season i{background:#7fc0d6}
.ri .n{flex:1;min-width:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ri .m{font-size:10px;color:var(--mut);margin-left:6px;white-space:nowrap}
.ri.sel{background:var(--line);color:var(--acc);font-weight:600}
#chartbox{height:178px;flex:none;margin-top:8px;padding:8px 10px}
#cdots{display:flex}
#cdots{flex:none}
.hd em{min-width:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
#cdots b{width:4px;height:4px;padding:6px 2px;border-radius:50%;background:var(--line);background-clip:content-box;-webkit-background-clip:content-box;cursor:pointer}
.hmw{display:flex;flex-direction:column;height:138px}
.hmr{flex:1;display:flex;align-items:stretch;margin-bottom:2px}
.hmr span{width:30px;flex:none;font-size:9px;color:var(--mut);text-align:right;padding-right:5px;line-height:1.9}
.hmr i{flex:1;margin:0 1px;border-radius:2px;background:var(--acc)}
.hmx{display:flex;height:15px}
.hmx span{width:30px;flex:none}
.hmx u{flex:1;text-decoration:none;position:relative}
.hmx u b{position:absolute;left:0;top:2px;font-size:9px;font-weight:400;color:var(--mut);white-space:nowrap}
#bpi i{display:inline-block;width:12px;height:12px;border-radius:6px;background:#8a8a8a;margin-left:8px}
#sensor,#info{cursor:pointer}
#vclock{text-align:center}
#vclock .vsec{text-align:left}
.vcn{font-size:10.5px;color:var(--mut);text-align:left;margin-bottom:2px}
#vclock svg{width:210px;height:210px}
#nightstat{position:fixed;left:0;top:0;right:0;bottom:0;background:rgba(0,0,0,.75);display:none;z-index:60}
#nightstat.on{display:block}
#nightcard{position:absolute;left:50%;top:50%;width:780px;margin-left:-390px;max-height:92%;-webkit-transform:translateY(-50%);transform:translateY(-50%);background:var(--card);border:1px solid var(--line);border-radius:16px;padding:16px 18px 14px;overflow:hidden}
#nighthead{font-family:Georgia,serif;font-size:22px;padding-right:40px}
#nightsub{font-size:12.5px;color:var(--mut);margin:3px 0 10px}
#nightclose{position:absolute;right:12px;top:10px;width:34px;height:34px;border-radius:17px;border:0;background:var(--line);color:var(--txt);font-size:18px;cursor:pointer;-webkit-appearance:none}
#nightcols{display:flex}
#nightL{width:300px;flex:none;margin-right:16px}
#nightR{flex:1;min-width:0;text-align:center}
#nightlist{height:340px;overflow-y:auto;-webkit-overflow-scrolling:touch}
.nr{display:flex;align-items:center;font-size:12.5px;height:28px;border-bottom:1px solid var(--line);cursor:pointer}
.nr span{flex:1;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.nr b{width:34px;text-align:right;font-weight:600}
.nr em{width:92px;text-align:right;font-style:normal;color:var(--mut);font-size:11px}
.nr.sel{color:var(--acc)}
#nightclock svg{width:250px;height:250px}
#nightcname{font-size:13px;margin:0 0 4px}
#nightchips{max-height:62px;overflow-y:auto;-webkit-overflow-scrolling:touch;text-align:left}
#nightchips u{display:inline-block;text-decoration:none;font-size:10.5px;border:1px solid var(--line);border-radius:11px;padding:3px 8px;margin:0 4px 4px 0;color:var(--mut);cursor:pointer}
#nightchips u.sel{background:var(--acc);color:#10170f;border-color:var(--acc)}
#wxstat{position:fixed;left:0;top:0;right:0;bottom:0;background:rgba(0,0,0,.75);display:none;z-index:60}
#wxstat.on{display:block}
#wxcard{position:absolute;left:50%;top:50%;width:720px;margin-left:-360px;max-height:92%;-webkit-transform:translateY(-50%);transform:translateY(-50%);background:var(--card);border:1px solid var(--line);border-radius:16px;padding:16px 18px 12px;overflow-y:auto;-webkit-overflow-scrolling:touch}
#wxhead{font-family:Georgia,serif;font-size:22px;padding-right:40px;margin-bottom:8px}
#wxclose{position:absolute;right:12px;top:10px;width:34px;height:34px;border-radius:17px;border:0;background:var(--line);color:var(--txt);font-size:18px;cursor:pointer;-webkit-appearance:none}
.wxs{margin-bottom:12px}
.wxs .cw{margin-top:4px}
.wxs .pim .v small{font-size:12px;font-weight:400;color:var(--mut)}
.wxf{border:1px dashed var(--line);border-radius:12px;padding:10px 10px 4px;margin-top:6px}
.wxf .note{font-size:11px;color:var(--mut);margin:-2px 0 8px}
.wxd{display:flex;margin:0 -4px}
.wxd>div{flex:1;margin:0 4px 8px;background:var(--bg);border-radius:10px;padding:8px 9px;font-size:12px}
.wxd b{display:block;font-size:13px;margin-bottom:2px}
#bset{position:relative}
#bsetdot{display:none;position:absolute;right:-2px;top:-2px;width:9px;height:9px;border-radius:5px;background:#e5b062}
#setstat{position:fixed;left:0;top:0;right:0;bottom:0;background:rgba(0,0,0,.75);display:none;z-index:60}
#setstat.on{display:block}
#setcard{position:absolute;left:50%;top:50%;width:520px;margin-left:-260px;max-height:90%;-webkit-transform:translateY(-50%);transform:translateY(-50%);background:var(--card);border:1px solid var(--line);border-radius:16px;padding:16px 20px 8px;overflow-y:auto;-webkit-overflow-scrolling:touch}
#sethead{font-family:Georgia,serif;font-size:22px;margin-bottom:8px}
.srow{display:flex;align-items:center;padding:11px 0;border-top:1px solid var(--line);font-size:15px}
.srow>span{flex:1}
.srow small{display:block;font-size:11px;color:var(--mut);margin-top:2px}
.srow.tap{cursor:pointer}
.sw{width:54px;height:30px;border-radius:15px;background:var(--line);border:0;position:relative;flex:none;cursor:pointer;-webkit-appearance:none;padding:0}
.sw:after{content:'';position:absolute;left:3px;top:3px;width:24px;height:24px;border-radius:12px;background:#fff}
.sw.on{background:var(--acc)}
.sw.on:after{left:27px}
.sw.bad{background:#c0564b}
.sw.off{opacity:.45}
#pistat{position:fixed;left:0;top:0;right:0;bottom:0;background:rgba(0,0,0,.75);display:none;z-index:60}
#pistat.on{display:block}
#picard{position:absolute;left:50%;top:50%;width:700px;margin-left:-350px;max-height:88%;-webkit-transform:translateY(-50%);transform:translateY(-50%);background:var(--card);border:1px solid var(--line);border-radius:16px;padding:16px 18px 14px;overflow-y:auto;-webkit-overflow-scrolling:touch}
#pihead{font-family:Georgia,serif;font-size:22px;padding-right:40px}
#pisum{font-size:12.5px;margin:4px 0 12px;color:var(--mut)}
#piclose,#setclose{position:absolute;right:12px;top:10px;width:34px;height:34px;border-radius:17px;border:0;background:var(--line);color:var(--txt);font-size:18px;cursor:pointer;-webkit-appearance:none}
.pig{display:flex;flex-wrap:wrap;margin:0 -4px}
.pim{width:25%;box-sizing:border-box;padding:0 4px;margin-bottom:8px}
.pim>div{background:var(--bg);border-radius:10px;padding:8px 9px;height:84px}
.pim .k{font-size:9.5px;letter-spacing:1.2px;text-transform:uppercase;color:var(--mut)}
.pim .v{font-size:20px;font-weight:600;margin-top:2px;white-space:nowrap}
.pim .s{font-size:10.5px;color:var(--mut);margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.pib{height:5px;border-radius:3px;background:var(--line);margin-top:5px;overflow:hidden}
.pib i{display:block;height:100%}
.pi2{display:flex;margin-top:4px}
.pi2>div{flex:1}
.pi2>div+div{margin-left:14px}
.pit{font-size:10px;letter-spacing:1.5px;text-transform:uppercase;color:var(--mut);margin-bottom:5px}
.pir{display:flex;align-items:center;font-size:12px;height:22px}
.pir span{flex:1;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.pir b{font-weight:600;margin-left:8px}
.pir u{display:inline-block;width:9px;height:9px;border-radius:5px;margin-right:8px;text-decoration:none}
#brefresh{font-size:14px;line-height:1;padding:2px 9px}
#cdots b.on{background:var(--acc)}
.mks{position:absolute;left:0;right:0;top:0;bottom:15px}
.mk{position:absolute;width:22px;height:22px;margin:-11px 0 0 -11px;cursor:pointer}
.mk i{position:absolute;left:8px;top:8px;width:6px;height:6px;border-radius:3px;background:var(--acc)}
.mk.sel i{background:#fff;width:8px;height:8px;left:7px;top:7px}
.mk em{position:absolute;left:11px;bottom:19px;-webkit-transform:translateX(-50%);transform:translateX(-50%);font-style:normal;font-size:9px;color:var(--txt);background:var(--card);padding:0 3px;border-radius:3px;white-space:nowrap}
.cw{display:flex;height:138px}
.yax{width:30px;flex:none;display:flex;flex-direction:column;justify-content:space-between;text-align:right;font-size:9px;color:var(--mut);padding:0 5px 15px 0}
.plot{flex:1;position:relative;min-width:0}
.bars{display:flex;height:100%}
.b{flex:1;display:flex;flex-direction:column;margin:0;min-width:0}
.bi{flex:1;display:flex;align-items:flex-end;border-bottom:1px solid var(--line);background:linear-gradient(rgba(255,255,255,.07),rgba(255,255,255,.07)) 0 0/100% 1px no-repeat,linear-gradient(rgba(255,255,255,.07),rgba(255,255,255,.07)) 0 50%/100% 1px no-repeat}
.bi i{display:block;position:relative;min-height:1px;transition:background-color 1.5s;background-color:var(--acc)}
.bi i em{position:absolute;left:50%;bottom:100%;-webkit-transform:translateX(-50%);transform:translateX(-50%);font-style:normal;font-size:9px;color:var(--txt);white-space:nowrap;margin-bottom:2px}
.pkc .bars{padding-top:13px;box-sizing:border-box}
.pkc .yax{padding-top:13px}
.bi i{width:56%;margin:0 auto;border-radius:5px 5px 0 0;background-image:linear-gradient(to top,rgba(16,23,15,.5),rgba(16,23,15,0))}
.b u{display:block;height:15px;position:relative;text-decoration:none}
.b u span{position:absolute;left:50%;top:2px;-webkit-transform:translateX(-50%);transform:translateX(-50%);font-size:9px;color:var(--mut);white-space:nowrap}
.plot svg{position:absolute;left:0;right:0;top:0;bottom:15px;width:100%;height:calc(100% - 15px)}
.hb{display:flex;flex-wrap:wrap}
.hr{width:50%;height:24px;padding:0 8px 0 0;position:relative}
.hr:nth-child(even){padding:0 0 0 8px}
.hr span{display:block;font-size:10.5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;width:85%}
.hr s{position:absolute;right:8px;top:0;font-size:10.5px;text-decoration:none;color:var(--mut)}
.hr:nth-child(even) s{right:0}
.hr div{height:5px;background:var(--acc) linear-gradient(to right,rgba(16,23,15,.45),rgba(16,23,15,0));border-radius:3px;margin-top:2px}
#viewer{position:fixed;left:0;top:0;right:0;bottom:0;background:rgba(0,0,0,.8);display:none;z-index:50}
#viewer.on{display:block}
#vcard{position:absolute;left:22px;right:22px;top:22px;bottom:22px;background:var(--card);border-radius:16px;display:flex;overflow:hidden}
#vphoto{flex:1;min-width:0;cursor:default}
#vinfo{width:340px;flex:none;padding:18px 18px 14px;overflow-y:auto;-webkit-overflow-scrolling:touch}
#vname{font-family:Georgia,serif;font-size:30px;line-height:1.1;padding-right:34px}
#vsci{font-size:13px;font-style:italic;color:var(--mut);margin-top:3px}
#vtags{margin-top:9px}
#vrow{display:flex;align-items:center;margin-top:12px}
#vplay{width:46px;height:46px;border-radius:23px;border:0;background:var(--acc);color:#10170f;font-size:16px;flex:none;margin-right:10px;-webkit-appearance:none;cursor:pointer}
#vspec{height:64px;flex:1;min-width:0;object-fit:fill;border-radius:5px;background:#0003}
#vfacts .fact{font-size:13px;line-height:1.4;margin-top:9px}
#vclose{position:absolute;right:12px;top:10px;width:34px;height:34px;border-radius:17px;border:0;background:var(--line);color:var(--txt);font-size:18px;cursor:pointer;-webkit-appearance:none}
#keep{position:fixed;left:0;top:0;width:16px;height:12px;opacity:.05;pointer-events:none}
.hbtn.bad{background:#c0564b;color:#fff;border-color:#c0564b}
.hbtn.off{opacity:.45}
#live{position:absolute;left:8px;top:8px;z-index:2;background:#c0392bdd;color:#fff;font-size:10.5px;font-weight:700;letter-spacing:1.2px;padding:4px 9px 4px 8px;border-radius:12px;display:none}
#live.old{background:#3a3a3acc}
#live i{display:inline-block;width:8px;height:8px;border-radius:4px;background:#fff;margin-right:6px;-webkit-animation:pulse 1.4s infinite;animation:pulse 1.4s infinite}
#live.old i{-webkit-animation:none;animation:none;opacity:.5}
@-webkit-keyframes pulse{0%{opacity:1}50%{opacity:.25}100%{opacity:1}}
@keyframes pulse{0%{opacity:1}50%{opacity:.25}100%{opacity:1}}
#hrib{top:38px}
#vebird{display:none;margin-top:9px;font-size:12.5px;color:var(--acc);text-decoration:none;border:1px solid var(--acc);border-radius:12px;padding:4px 11px;-webkit-tap-highlight-color:transparent}
.vstats{display:flex;margin-top:12px;border-top:1px solid var(--line);border-bottom:1px solid var(--line)}
.vst{flex:1;padding:8px 6px 8px 0}
.vst+.vst{padding-left:10px;border-left:1px solid var(--line)}
.vst .k{font-size:9.5px;letter-spacing:1.2px;text-transform:uppercase;color:var(--mut)}
.vst .v{font-size:16px;font-weight:600;color:var(--acc);margin-top:2px}
.vst .s{font-size:10.5px;color:var(--mut);margin-top:1px}
.vsec{font-size:10px;letter-spacing:1.5px;text-transform:uppercase;color:var(--mut);margin:14px 0 6px}
#vfacts .fact{border-top:1px solid var(--line);padding-top:8px}
#vfacts .fact:first-child{border-top:0;padding-top:0}
#bubbles{position:fixed;right:14px;top:44px;width:300px;z-index:40}
.bub{background:var(--card);border:1px solid var(--line);border-left:5px solid #9aa89c;border-radius:10px;padding:8px 30px 8px 10px;margin-bottom:7px;position:relative;cursor:pointer;box-shadow:0 4px 14px #0008}
.bub.new{border-left-color:#6fcf8a}.bub.return{border-left-color:#e5b062}.bub.season{border-left-color:#7fc0d6}.bub.rare{border-left-color:#c9b6e8}
.bub .bk{font-size:9.5px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;color:var(--mut)}
.bub .bn{font-family:Georgia,serif;font-size:17px;margin-top:1px}
.bub .bm{font-size:11px;color:var(--mut);margin-top:1px}
.bub u{position:absolute;right:8px;top:5px;text-decoration:none;color:var(--mut);font-size:15px;padding:2px 4px;cursor:pointer}
.hax{display:flex;justify-content:space-between;font-size:9px;color:var(--mut);margin-top:6px;border-top:1px solid var(--line);padding-top:2px}
</style>
</head>
<body>
<div id="app">
  <div id="top">
    <div id="brand">BIRD WEATHER</div><div id="info"></div><div id="sp"></div>
    <div id="sensor"></div>
    <button id="brefresh" class="hbtn" title="Refresh page">&#8635;</button><button id="bset" class="hbtn">Settings<i id="bsetdot"></i></button><button id="bnight" class="hbtn">Night</button><span id="blisten"><i></i><b>Checking…</b></span>
  </div>
  <div id="tiles"></div>
  <div id="main">
    <div id="hero" class="box">
      <div id="hphoto" class="pbox"><div class="bg"></div><img id="himg" class="ph" alt=""><div id="live"><i></i><span id="livet">LIVE &middot; DETECTED</span></div><div id="hrib"></div><div id="hcredit"></div></div>
      <div id="hbody">
        <div id="hname">Listening…</div>
        <div id="hsci"></div>
        <div id="hmeta"></div>
        <div id="hrow"><button id="play">&#9654;</button><img id="spec" alt=""></div>
        <div id="hfact" class="fact"></div>
      </div>
    </div>
    <div id="right">
      <div id="rot" class="box">
        <div id="rbird">
          <div class="hd">New, returning &amp; heard today<i></i><span id="rcount"></span></div>
          <div id="rphoto" class="pbox"><div class="bg"></div><img id="rimg" class="ph" alt=""></div>
          <div id="rhead"><div id="rname"></div><span id="rtag" class="tag"></span><span id="rconf"></span></div>
          <div id="rfacts"></div>
        </div>
        <div id="rside">
          <div id="rsA"><div class="sec">New · returning · 1st this season</div><div id="rlistA" class="rl"></div></div>
          <div id="rsB"><div class="sec" id="hB">Heard today</div><div id="rlistB" class="rl"></div></div>
        </div>
      </div>
      <div id="chartbox" class="box">
        <div class="hd"><span id="ctitle"></span><em id="cnote"></em><i></i><span id="cnum"></span><div id="cdots"></div></div>
        <div id="cbody"></div>
      </div>
    </div>
  </div>
</div>
<div id="viewer">
  <div id="vcard">
    <div id="vphoto" class="pbox"><div class="bg"></div><img id="vimg" class="ph" alt=""></div>
    <div id="vinfo">
      <button id="vclose">&#10005;</button>
      <div id="vname"></div><div id="vsci"></div><div id="vtags"></div>
      <a id="vebird" href="#" target="_blank" rel="noopener">Explore on eBird &rarr;</a>
      <div id="vstats" class="vstats"></div>
      <div id="vclock"></div>
      <div class="vsec">Listen</div>
      <div id="vrow"><button id="vplay">&#9654;</button><img id="vspec" alt=""></div>
      <div class="vsec">About this bird</div>
      <div id="vfacts"></div>
    </div>
  </div>
</div>
<div id="setstat"><div id="setcard"><button id="setclose">&#10005;</button><div id="sethead">Settings</div>
  <div class="srow"><span>Alerts<small>Bubble for new, returning, rare and first-of-season birds</small></span><button id="balert" class="sw"></button></div>
  <div class="srow"><span>Alert sound<small>Chime with each bubble</small></span><button id="bsound" class="sw"></button></div>
  <div class="srow"><span>Detection beep<small>Short beep when new detections arrive</small></span><button id="bbeep" class="sw"></button></div>
  <div class="srow"><span>Moon alert<small>Bubble on new moon and full moon days</small></span><button id="bmoon" class="sw"></button></div>
  <div class="srow"><span>Dim screen<small>Darker colours for the evening</small></span><button id="bdim" class="sw"></button></div>
  <div class="srow"><span>Keep awake<small id="bawst">Off</small></span><button id="bawake" class="sw"></button></div>
  <div class="srow tap" id="bpi"><span>Raspberry Pi status<small>Temperature, memory, Wi-Fi, restart</small></span><i></i></div>
</div></div>
<div id="nightstat"><div id="nightcard"><button id="nightclose">&#10005;</button><div id="nighthead">Tonight so far</div><div id="nightsub"></div>
  <div id="nightcols"><div id="nightL"><div id="nightlist"></div></div><div id="nightR"><div id="nightcname"></div><div id="nightclock"></div><div id="nightchips"></div></div></div>
</div></div>
<div id="wxstat"><div id="wxcard"><button id="wxclose">&#10005;</button><div id="wxhead">Weather &amp; moon</div><div id="wxbody"></div></div></div>
<div id="pistat"><div id="picard"><button id="piclose">&#10005;</button><div id="pihead">Raspberry Pi status</div><div id="pisum">Loading…</div><div id="pibody"></div><div id="pirst"></div></div></div>
<div id="bubbles"></div>
<video id="keep" src="keep.php?v=2" muted loop playsinline webkit-playsinline></video>
<script>
var API = 'api.php';
var HOST = 'http://' + location.hostname;
var D = null, photos = {}, facts = {}, pend = {};
var items = [], itemsSig = '', selSci = '', pausedUntil = 0, rCount = 0, hfIdx = 0;
var chartIdx = 0, chartPause = 0, heroKey = '', themedKey = '', audio = null;
var MOON = ['🌑', '🌒', '🌓', '🌔', '🌕', '🌖', '🌗', '🌘'];
var MON = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
var DAYS = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

function $(id) { return document.getElementById(id); }
function esc(s) {
  return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
  });
}
function pad(n) { return (n < 10 ? '0' : '') + n; }
function fmt(n) { return String(n).replace(/\B(?=(\d{3})+(?!\d))/g, ','); }
function hm(min) { return pad(Math.floor(min / 60)) + ':' + pad(Math.round(min % 60)); }
function hash(s) {
  var h = 0;
  for (var i = 0; i < s.length; i++) { h = (h * 31 + s.charCodeAt(i)) % 100000; }
  return h;
}
function ago(s) {
  if (s < 60) { return 'just now'; }
  if (s < 3600) { return Math.floor(s / 60) + ' min ago'; }
  if (s < 86400) { return Math.floor(s / 3600) + ' h ago'; }
  return Math.floor(s / 86400) + ' d ago';
}
function getJson(url, ok, fail) {
  var x = new XMLHttpRequest();
  x.open('GET', url, true);
  x.timeout = 40000;
  x.onreadystatechange = function () {
    if (x.readyState !== 4) { return; }
    var j = null;
    try { j = JSON.parse(x.responseText); } catch (e) { j = null; }
    if (x.status === 200 && j) { ok(j); } else if (fail) { fail(); }
  };
  x.send();
}

/* ---------- photo + facts loading (cached in memory, stored on the Pi) ---------- */
function finish(k) {
  var a = pend[k] || [];
  delete pend[k];
  for (var i = 0; i < a.length; i++) { a[i](); }
}
function ensure(kind, sci, com, cb) {
  var store = kind === 'p' ? photos : facts;
  if (store.hasOwnProperty(sci)) { cb(); return; }
  var k = kind + sci;
  if (pend[k]) { pend[k].push(cb); return; }
  pend[k] = [cb];
  var url = kind === 'p'
    ? API + '?action=image&sci_name=' + encodeURIComponent(sci)
    : API + '?action=facts&sci_name=' + encodeURIComponent(sci) + '&com_name=' + encodeURIComponent(com || '');
  getJson(url, function (j) {
    if (kind === 'p') {
      var d = j.data || {};
      photos[sci] = (j.status === 'success' && d.image_url)
        ? { url: d.image_url, credit: (d.author_name || d.author) ? '© ' + (d.author_name || d.author) : '' } : null;
    } else {
      facts[sci] = j.status === 'success' ? j.facts : [];
    }
    finish(k);
  }, function () { store[sci] = kind === 'p' ? null : []; finish(k); });
}
function loadBird(sci, com, cb) {
  ensure('p', sci, com, cb);
  ensure('f', sci, com, cb);
}
// Whole photo (never cropped) over a blurred copy of itself.
function setImg(img, sci) {
  var p = photos[sci], bg = img.parentNode.querySelector('.bg');
  if (p) {
    if (img.getAttribute('src') !== p.url) {
      img.setAttribute('src', p.url);
      if (bg) { bg.style.backgroundImage = 'url("' + p.url + '")'; }
    }
  } else {
    img.removeAttribute('src');
    if (bg) { bg.style.backgroundImage = 'none'; }
  }
}

/* ---------- theme from the latest bird photo ---------- */
// h = hue 0-359, s = saturation 0-1 of the bird's dominant colour.
function setTheme(h, s) {
  var st = document.documentElement.style, sat = Math.max(0.4, Math.min(0.8, s)) * 100;
  st.setProperty('--bg', 'hsl(' + h + ',' + Math.round(sat * 0.55) + '%,10%)');
  st.setProperty('--card', 'hsl(' + h + ',' + Math.round(sat * 0.5) + '%,16%)');
  st.setProperty('--line', 'hsl(' + h + ',' + Math.round(sat * 0.45) + '%,26%)');
  st.setProperty('--acc', 'hsl(' + h + ',' + Math.round(Math.max(sat, 55)) + '%,66%)');
}
// Dominant hue: 12 hue bins weighted by saturation x brightness; the heaviest bin wins.
function themeFrom(url, sci) {
  var im = new Image();
  im.onload = function () {
    try {
      var c = document.createElement('canvas');
      c.width = 48; c.height = 36;
      var g = c.getContext('2d');
      g.drawImage(im, 0, 0, 48, 36);
      var p = g.getImageData(0, 0, 48, 36).data, W = [], SX = [], SY = [], SS = [], k, i;
      for (k = 0; k < 12; k++) { W.push(0); SX.push(0); SY.push(0); SS.push(0); }
      for (i = 0; i < p.length; i += 4) {
        var r = p[i] / 255, gg = p[i + 1] / 255, b = p[i + 2] / 255;
        var mx = Math.max(r, gg, b), mn = Math.min(r, gg, b), d = mx - mn;
        if (d < 0.15 || mx < 0.25) { continue; }
        var hh = mx === r ? ((gg - b) / d + 6) % 6 : (mx === gg ? (b - r) / d + 2 : (r - gg) / d + 4);
        var a = hh * Math.PI / 3, wt = d * mx, bin = Math.floor(hh * 2) % 12;
        W[bin] += wt; SX[bin] += Math.cos(a) * wt; SY[bin] += Math.sin(a) * wt; SS[bin] += (d / mx) * wt;
      }
      var best = 0;
      for (k = 1; k < 12; k++) { if (W[k] > W[best]) { best = k; } }
      if (W[best] > 0) {
        setTheme(Math.round((Math.atan2(SY[best], SX[best]) * 180 / Math.PI + 360) % 360), SS[best] / W[best]);
        return;
      }
    } catch (e) { /* fall through */ }
    setTheme(hash(sci) % 360, 0.5);
  };
  im.onerror = function () { setTheme(hash(sci) % 360, 0.5); };
  im.src = url;
}

/* ---------- hero (latest bird) ---------- */
function recordingUrl(b) {
  var folder = b.Com_Name.replace(/ /g, '_').replace(/'/g, '');
  return HOST + '/By_Date/' + encodeURIComponent(b.Date) + '/' + encodeURIComponent(folder) + '/' + encodeURIComponent(b.File_Name);
}
var PLAY = '&#9654;', PAUSE = '&#10074;&#10074;', audioBtn = null, heroRibs = '';
function stopAudio() {
  if (audio) { audio.pause(); audio = null; }
  audioBtn = null;
  $('play').innerHTML = PLAY;
  $('vplay').innerHTML = PLAY;
}
function playRec(rec, btn) {
  var same = audio && audioBtn === btn;
  stopAudio();
  if (same || !rec) { return; }
  audio = new Audio(recordingUrl(rec));
  audioBtn = btn;
  audio.onended = stopAudio;
  audio.onerror = stopAudio;
  btn.innerHTML = PAUSE;
  audio.play();
}
function paintHeroFact() {
  var pool = D && D.latest ? facts[D.latest.Sci_Name] || [] : [];
  $('hfact').textContent = pool.length ? pool[hfIdx % pool.length] : '';
}
function paintHero() {
  var b = D.latest, p = photos[b.Sci_Name];
  setImg($('himg'), b.Sci_Name);
  $('hcredit').textContent = p ? p.credit : '';
  paintHeroFact();
  if (themedKey !== heroKey) {
    themedKey = heroKey;
    if (p) { themeFrom(p.url, b.Sci_Name); } else { setTheme(hash(b.Sci_Name) % 360, 0.5); }
  }
}
function renderHero() {
  var b = D.latest;
  if (!b) { return; }
  var key = b.Date + b.Time + b.File_Name;
  $('hmeta').innerHTML = b.Time.slice(0, 5) + ' &middot; ' + ago(b.ago) + ' &middot; <b>' + Math.round(b.Confidence * 100) + '% confidence</b>' +
    (b.today_count ? ' &middot; ' + b.today_count + '&times; today' : '');
  var lv = $('live'), fresh = b.ago < 600;
  lv.style.display = 'block';
  lv.className = fresh ? '' : 'old';
  $('livet').innerHTML = fresh ? 'LIVE &middot; DETECTED' : 'LAST HEARD';
  if (key === heroKey) { return; }
  heroKey = key;
  hfIdx = 0;
  stopAudio();
  $('hname').textContent = b.Com_Name;
  $('hsci').textContent = b.Sci_Name;
  var rb = '', i;
  for (i = 0; i < b.ribbons.length; i++) {
    var k = b.ribbons[i].kind;
    rb += '<span class="rib ' + k + '">' + (k === 'new' ? 'NEW SPECIES' : k === 'return' ? 'RETURNING' : 'SEASON’S FIRST') + '</span>';
  }
  if (D.today.topBird && D.today.topBird.name === b.Com_Name) { rb += '<span class="rib day">BIRD OF THE DAY</span>'; }
  for (i = 0; i < D.regulars.length; i++) {
    if (D.regulars[i].name === b.Com_Name) { rb += '<span class="rib reg">7-DAY REGULAR</span>'; break; }
  }
  $('hrib').innerHTML = rb;
  heroRibs = rb;
  var sp = $('spec');
  sp.style.display = '';
  sp.onerror = function () { sp.style.display = 'none'; };
  sp.setAttribute('src', recordingUrl(b) + '.png');
  paintHero();
  loadBird(b.Sci_Name, b.Com_Name, function () { if (D.latest.Sci_Name === b.Sci_Name) { paintHero(); } });
}
$('play').onclick = function () { if (D && D.latest) { playRec(D.latest, $('play')); } };

/* ---------- tiles + header ---------- */
function renderTiles() {
  var t = D.today, a = D.totals;
  var tiles = [
    ['Detections', fmt(t.detections), 'yesterday ' + fmt(t.yesterday) + ' by now'],
    ['Species', t.species, a.species + ' all-time'],
    ['Busiest hour', t.busiest ? pad(t.busiest.hour) + ':00' : '—', t.busiest ? t.busiest.count + ' detections' : ''],
    ['Bird of the day', t.topBird ? t.topBird.name : '—', t.topBird ? t.topBird.c + ' detections' : '', 1],
    ['First light', t.firstBird ? t.firstBird.time.slice(0, 5) : '—', t.firstBird ? t.firstBird.name : ''],
    ['Rarest today', t.rarest ? t.rarest.name : '—', t.rarest ? 'only ' + fmt(t.rarest.total) + ' ever' : '', 1],
    ['Sunrise · sunset', (D.sun.rise || '--') + ' · ' + (D.sun.set || '--'), 'moon ' + D.moon.lit + '% lit', 1],
    ['7-day regulars', D.regulars.length, 'heard every day']
  ];
  var h = '';
  for (var i = 0; i < tiles.length; i++) {
    var x = tiles[i];
    h += '<div class="tile"><div class="tl">' + esc(x[0]) + '</div><div class="tv' + (x[3] ? ' t' : '') + '">' + esc(x[1]) +
      '</div><div class="ts">' + esc(x[2]) + '</div></div>';
  }
  $('tiles').innerHTML = h;
}
function tick() {
  var d = new Date();
  var s = '<b>' + DAYS[d.getDay()] + ' ' + d.getDate() + ' ' + MON[d.getMonth()] + '</b> &middot; <b>' + pad(d.getHours()) + ':' + pad(d.getMinutes()) + '</b>';
  if (D) { s += ' &middot; ' + MOON[D.moon.idx] + ' ' + D.moon.name + ' &middot; ' + D.season; }
  $('info').innerHTML = s;
}

/* ---------- rotator: one bird at a time + permanent name list ---------- */
function buildItems() {
  var out = [], seen = {}, tm = {}, i, s;
  for (i = 0; i < D.todaySpecies.length; i++) { tm[D.todaySpecies[i].sci] = D.todaySpecies[i]; }
  for (i = 0; i < D.firsts.length; i++) {
    var f = D.firsts[i];
    if (seen[f.sci]) { continue; }
    seen[f.sci] = 1;
    var tag = f.kind === 'new' ? 'New species' : f.kind === 'return' ? 'Back after ' + f.note : 'Season’s first · ' + f.note;
    s = tm[f.sci];
    out.push({ kind: f.kind, name: f.name, sci: f.sci, tag: tag + ' · ' + ago(f.age), conf: Math.max(f.conf || 0, s ? s.conf : 0),
               m: s ? '×' + s.c + ' ' + s.last.slice(0, 5) : ago(f.age) });
  }
  var ts = D.todaySpecies.slice(0).sort(function (a, b) { return a.last < b.last ? 1 : -1; });
  for (i = 0; i < ts.length; i++) {
    s = ts[i];
    if (seen[s.sci]) { continue; }
    out.push({ kind: 'today', name: s.name, sci: s.sci, conf: s.conf, tag: 'Heard ' + s.c + '× today · last ' + s.last.slice(0, 5),
               m: '×' + s.c + ' ' + s.last.slice(0, 5) });
  }
  return out;
}
function renderRotator() {
  var list = buildItems(), sig = '', i;
  for (i = 0; i < list.length; i++) { sig += list[i].sci + list[i].kind + list[i].m + '|'; }
  items = list;
  if (sig !== itemsSig) {
    itemsSig = sig;
    var hA = '', hB = '', nf = 0;
    for (i = 0; i < list.length; i++) {
      var it = list[i];
      var row = '<div class="ri ' + it.kind + '" data-sci="' + esc(it.sci) + '"><i></i><span class="n">' + esc(it.name) +
        '</span><span class="m">' + esc(it.m) + '</span></div>';
      if (it.kind === 'today') { hB += row; } else { hA += row; nf++; }
    }
    $('hB').textContent = 'Heard today · ' + (list.length - nf) + ' more';
    $('rlistA').innerHTML = hA || '<div class="sec">None in the last 7 days</div>';
    $('rlistB').innerHTML = hB || '<div class="sec">No birds yet today</div>';
    // Direct handlers: iOS Safari ignores taps on plain divs when the handler is delegated.
    var rows = $('rot').querySelectorAll('.ri');
    for (i = 0; i < rows.length; i++) { rows[i].onclick = pickBird; }
  }
  var found = false;
  for (i = 0; i < list.length; i++) { if (list[i].sci === selSci) { found = true; } }
  selectBird(found ? selSci : (list.length ? list[0].sci : ''), true);
}
function findItem(sci) {
  for (var i = 0; i < items.length; i++) { if (items[i].sci === sci) { return i; } }
  return -1;
}
function paintRotator() {
  var i = findItem(selSci);
  if (i < 0) { $('rname').textContent = ''; $('rfacts').innerHTML = ''; $('rtag').style.display = 'none'; return; }
  var it = items[i], pool = facts[it.sci] || [], h = '';
  $('rname').textContent = it.name;
  $('rtag').style.display = '';
  $('rtag').className = 'tag ' + it.kind;
  $('rtag').textContent = it.tag;
  $('rconf').textContent = it.conf ? 'best ' + Math.round(it.conf * 100) + '%' : '';
  paintRcount();
  setImg($('rimg'), it.sci);
  if (pool.length) {
    var off = hash(it.sci) + rCount * 2;
    for (var k = 0; k < Math.min(4, pool.length); k++) { h += '<div class="fact">' + esc(pool[(off + k) % pool.length]) + '</div>'; }
  }
  if ($('rfacts').getAttribute('data-sci') !== it.sci + rCount) {
    $('rfacts').setAttribute('data-sci', it.sci + rCount);
    $('rfacts').scrollTop = 0;
    scr.rfacts.hold = 100;   // 5 s before the facts start scrolling
  }
  $('rfacts').innerHTML = h;
}
function paintRcount() {
  var i = findItem(selSci), paused = new Date().getTime() < pausedUntil;
  $('rcount').textContent = (paused ? 'paused · tap to resume · ' : '') + (i + 1) + ' / ' + items.length;
}
$('rcount').onclick = function () { pausedUntil = 0; paintRcount(); };
function selectBird(sci, keepScroll) {
  selSci = sci;
  var rows = $('rot').querySelectorAll('.ri'), sel = null, i;
  for (i = 0; i < rows.length; i++) {
    var on = rows[i].getAttribute('data-sci') === sci;
    rows[i].className = rows[i].className.replace(' sel', '') + (on ? ' sel' : '');
    if (on) { sel = rows[i]; }
  }
  if (sel && !keepScroll) { sel.parentNode.scrollTop = Math.max(0, sel.offsetTop - 80); }
  paintRotator();
  var k = findItem(sci);
  if (k >= 0) { loadBird(sci, items[k].name, function () { if (selSci === sci) { paintRotator(); } }); }
}
function pickBird() {
  pausedUntil = new Date().getTime() + 30000;
  rCount++;
  selectBird(this.getAttribute('data-sci'), true);
}

/* ---------- charts (swipe left/right) ---------- */
// o: n, bars[], yl[top,mid,bottom], xl(i), every, hl, lines[{v,min,max,color,dash}]
function chart(o) {
  var i, mx = 1, top = -1, peak = o.bars && !o.lines;   // peak: write the value above the tallest bar
  if (o.bars) { for (i = 0; i < o.bars.length; i++) { if (o.bars[i] > mx) { mx = o.bars[i]; top = i; } } }
  if (o.max) { mx = o.max; }
  var h = '<div class="cw' + (peak ? ' pkc' : '') + '"><div class="yax"><span>' + o.yl[0] + '</span><span>' + o.yl[1] + '</span><span>' + o.yl[2] + '</span></div><div class="plot"><div class="bars">';
  for (i = 0; i < o.n; i++) {
    h += '<div class="b"><div class="bi">' + (o.bars ? '<i style="height:' + (o.bars[i] / mx * 100) + '%;' +
      (o.col ? 'background-color:' + o.col(i) + ';' : '') + (o.hl !== undefined && i !== o.hl ? 'opacity:.5' : '') + '">' +
      (peak && i === top ? '<em>' + fmt(o.bars[i]) + '</em>' : '') + '</i>' : '') + '</div><u>' +
      (i % o.every === 0 ? '<span>' + esc(o.xl(i)) + '</span>' : '') + '</u></div>';
  }
  h += '</div>';
  if (o.lines) {
    h += '<svg viewBox="0 0 100 100" preserveAspectRatio="none">';
    for (var k = 0; k < o.lines.length; k++) {
      var L = o.lines[k], pts = '';
      for (i = 0; i < o.n; i++) {
        if (L.v[i] === null || L.v[i] === undefined) { continue; }
        pts += ((i + 0.5) / o.n * 100).toFixed(2) + ',' + (95 - (L.v[i] - L.min) / ((L.max - L.min) || 1) * 90).toFixed(2) + ' ';
      }
      h += '<polyline fill="none" stroke="' + L.color + '" stroke-width="2" vector-effect="non-scaling-stroke"' +
        (L.dash ? ' stroke-dasharray="5,4"' : '') + ' points="' + pts + '"/>';
    }
    h += '</svg>';
  }
  if (o.marks) {
    // Tap dots over the plot, same x/y maths as the lines. m: {i, v, min, max, label, sel, tap}
    h += '<div class="mks">';
    for (i = 0; i < o.marks.length; i++) {
      var m = o.marks[i];
      h += '<b class="mk' + (m.sel ? ' sel' : '') + '" data-i="' + m.i + '" style="left:' + ((m.i + 0.5) / o.n * 100).toFixed(2) + '%;top:' +
        (95 - (m.v - m.min) / ((m.max - m.min) || 1) * 90).toFixed(2) + '%"><i></i>' + (m.label ? '<em>' + esc(m.label) + '</em>' : '') + '</b>';
    }
    h += '</div>';
  }
  return h + '</div></div>';
}
function hbars(rows) {
  var mx = 1, i, h = '<div class="hb">';
  for (i = 0; i < rows.length; i++) { if (rows[i].c > mx) { mx = rows[i].c; } }
  for (i = 0; i < rows.length; i++) {
    h += '<div class="hr"><span>' + (i + 1) + '. ' + esc(rows[i].name) + '</span><s>' + fmt(rows[i].c) + '</s><div style="width:' + (rows[i].c / mx * 100) + '%"></div></div>';
  }
  return h + '</div><div class="hax"><span>0</span><span>' + fmt(Math.round(mx / 2)) + '</span><span>' + fmt(mx) + ' detections</span></div>';
}
function range(arr) {
  var mn = 1e9, mx = -1e9;
  for (var i = 0; i < arr.length; i++) {
    if (arr[i] === null) { continue; }
    if (arr[i] < mn) { mn = arr[i]; }
    if (arr[i] > mx) { mx = arr[i]; }
  }
  return mx < mn ? null : [mn, mx];
}
function maxOf(a) { var m = 1; for (var i = 0; i < a.length; i++) { if (a[i] > m) { m = a[i]; } } return m; }
var tempSel = -1;   // hour picked on the Temperature chart (-1 = latest)
var dawnSel = -1;   // day picked on the Dawn chorus chart (-1 = latest)
var CHARTS = [
  { t: 'Activity by hour', f: function () {
      var mx = maxOf(D.hourly);
      return { n: 'today · detections per hour', h: chart({ n: 24, bars: D.hourly, yl: [mx, Math.round(mx / 2), 0],
        xl: function (i) { return pad(i) + 'h'; }, every: 3, hl: parseInt(D.now.slice(11, 13), 10) }) }; } },
  { t: 'Detections per day', f: function () {
      var v = [], i;
      for (i = 0; i < D.days30.length; i++) { v.push(D.days30[i].c); }
      var mx = maxOf(v);
      return { n: 'last 30 days', h: chart({ n: v.length, bars: v, yl: [fmt(mx), fmt(Math.round(mx / 2)), 0],
        xl: function (k) { return parseInt(D.days30[k].d.slice(8), 10) + ' ' + MON[parseInt(D.days30[k].d.slice(5, 7), 10) - 1]; }, every: 5 }) }; } },
  { t: 'Top 10 species', f: function () { return { n: 'all time · bar length = detections', h: hbars(D.top) }; } },
  { t: 'Species per month', f: function () {
      var m = D.monthly.slice(-12), v = [], i;
      for (i = 0; i < m.length; i++) { v.push(m[i].s); }
      var mx = maxOf(v);
      return { n: 'different species heard each month', h: chart({ n: v.length, bars: v, yl: [mx, Math.round(mx / 2), 0],
        xl: function (k) { return MON[parseInt(m[k].m.slice(5, 7), 10) - 1] + ' ’' + m[k].m.slice(2, 4); }, every: 1 }) }; } },
  { t: 'Dawn chorus', f: function () {
      var f = [], s = [], i;
      for (i = 0; i < D.dawn.length; i++) { f.push(D.dawn[i].f); s.push(D.dawn[i].s); }
      var rf = range(f.concat(s));
      if (!rf) { return { n: '', h: '<div class="fact">Not enough data yet.</div>' }; }
      var lo = Math.floor(rf[0] / 30) * 30, hi = Math.ceil(rf[1] / 30) * 30;
      var marks = [], sel = (dawnSel >= 0 && dawnSel < f.length) ? dawnSel : f.length - 1, e;
      while (dawnSel < 0 && sel > 0 && f[sel] === null) { sel--; }   // today may have no bird yet
      for (i = 0; i < f.length; i++) {
        if (f[i] === null) { continue; }
        marks.push({ i: i, v: f[i], min: lo, max: hi, sel: i === sel, label: s[i] - f[i] >= 45 ? D.dawn[i].n : '' });
      }
      e = D.dawn[sel];
      var note = e.n ? DAYS[new Date(+e.d.slice(0, 4), +e.d.slice(5, 7) - 1, +e.d.slice(8)).getDay()] + ' ' + parseInt(e.d.slice(8), 10) + ' ' + MON[parseInt(e.d.slice(5, 7), 10) - 1] +
        ' · first heard ' + e.t + ' · ' + e.n : 'tap a dot to see the first bird of that day';
      return { n: note, after: function () {
          var mk = $('cbody').querySelectorAll('.mk');
          for (var q = 0; q < mk.length; q++) { mk[q].onclick = function () { dawnSel = parseInt(this.getAttribute('data-i'), 10); showChart(chartIdx); chartPause = new Date().getTime() + 40000; }; }
        },
        h: chart({ n: f.length, yl: [hm(hi), hm((lo + hi) / 2), hm(lo)],
        xl: function (k) { return parseInt(D.dawn[k].d.slice(8), 10) + ' ' + MON[parseInt(D.dawn[k].d.slice(5, 7), 10) - 1]; }, every: 5, marks: marks,
        lines: [{ v: s, min: lo, max: hi, color: '#e5b062', dash: 1 }, { v: f, min: lo, max: hi, color: 'var(--acc)' }] }) }; } },
  { t: 'After dark', f: function () {
      var t = D.extra.night.top, v = [], i;
      for (i = 0; i < t.length; i++) { v.push({ name: t[i].name + ' · ' + t[i].nights + ' nights', c: t[i].c }); }
      return { n: 'birds heard 21:00–04:30 · all time · bar length = detections', h: hbars(v) }; } },
  { t: 'Night calendar', f: function () {
      var g = D.extra.night.grid, days = D.extra.night.days, i, on = 0;
      if (!g.length) { return { n: '', h: '<div class="fact">No night detections yet.</div>' }; }
      for (i = 0; i < g[0].v.length; i++) { if (g[0].v[i]) { on++; } }
      return { n: g[0].name + ' called on ' + on + ' of the last 30 nights',
        h: heat(g.map(function (r) { return { lab: r.name, v: r.v }; }), { lw: 135, xl: function (k) { return k % 5 === 0 ? parseInt(days[k].slice(8), 10) + ' ' + MON[parseInt(days[k].slice(5, 7), 10) - 1] : ''; } }) }; } },
  { t: 'Temperature & air today', f: function () {
      var sh = D.sensorHourly, rt = range(sh.temp), rp = range(sh.pm), rh = range(sh.hum), pts = 0, i;
      for (i = 0; i < 24; i++) { if (sh.temp[i] !== null) { pts++; } }
      if (pts < 2) { return { n: '', h: '<div class="fact">Collecting sensor readings… this chart fills in as the day goes on.</div>' }; }
      var lines = [{ v: sh.temp, min: rt[0], max: rt[1], color: '#e5b062' }];
      if (rh) { lines.push({ v: sh.hum, min: rh[0], max: rh[1], color: '#7fc0d6' }); }
      if (rp) { lines.push({ v: sh.pm, min: rp[0], max: rp[1], color: '#d0524a', dash: 1 }); }
      var tm = (rt[0] + rt[1]) / 2, marks = [], sel = -1;
      for (i = 0; i < 24; i++) { if (sh.temp[i] !== null) { sel = i; } }   // default: latest hour
      if (tempSel >= 0 && sh.temp[tempSel] !== null) { sel = tempSel; }
      for (i = 0; i < 24; i++) {
        if (sh.temp[i] !== null) { marks.push({ i: i, v: sh.temp[i], min: rt[0], max: rt[1], sel: i === sel }); }
      }
      var note = pad(sel) + ':00 · ' + sh.temp[sel] + '°C' + (sh.hum[sel] !== null ? ' · ' + sh.hum[sel] + ' %' : '') + (sh.pm[sel] !== null ? ' · PM2.5 ' + sh.pm[sel] : '') + ' · tap a dot for another hour';
      return { n: note, after: function () {
          var mk = $('cbody').querySelectorAll('.mk');
          for (var q = 0; q < mk.length; q++) { mk[q].onclick = function () { tempSel = parseInt(this.getAttribute('data-i'), 10); showChart(chartIdx); chartPause = new Date().getTime() + 40000; }; }
        },
        h: chart({ n: 24, yl: [Math.round(rt[1]) + '°', Math.round(tm) + '°', Math.round(rt[0]) + '°'],
          xl: function (k) { return pad(k) + 'h'; }, every: 3, lines: lines, marks: marks }) }; } },
  { t: 'Activity by temperature', f: function () {
      var X = D.extra, b = X.tempBands, i;
      if (X.tempHours < 24 || !b.length) { return { n: '', h: '<div class="fact">Collecting data: needs about a day of sensor readings (' + X.tempHours + ' hours so far). It compares bird activity with temperature.</div>' }; }
      var v = [];
      for (i = 0; i < b.length; i++) { v.push(b[i].avg); }
      var mx = maxOf(v);
      return { n: 'average detections per hour in each temperature band · ' + X.tempHours + ' hours of data', h: chart({ n: b.length, bars: v, yl: [mx, Math.round(mx / 2), 0],
        xl: function (k) { return b[k].lo + '–' + (b[k].lo + 4) + '°'; }, every: 1 }) }; } },
  { t: 'Typical day vs today', f: function () {
      var X = D.extra, cur = parseInt(D.now.slice(11, 13), 10), today = [], i;
      for (i = 0; i < 24; i++) { today.push(i <= cur ? D.hourly[i] : null); }
      var mx = Math.max(maxOf(X.typical), maxOf(D.hourly));
      return { n: 'bars: 30-day average per hour · line: today so far', h: chart({ n: 24, bars: X.typical, max: mx, yl: [mx, Math.round(mx / 2), 0],
        xl: function (k) { return pad(k) + 'h'; }, every: 3, lines: [{ v: today, min: 0, max: mx, color: '#f0d27a' }] }) }; } },
  { t: 'Weekly rhythm', f: function () {
      var X = D.extra, mx = maxOf(X.weekday), days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
      return { n: 'average detections per weekday · last 8 weeks', h: chart({ n: 7, bars: X.weekday, yl: [mx, Math.round(mx / 2), 0],
        xl: function (k) { return days[k]; }, every: 1, hl: (new Date().getDay() + 6) % 7 }) }; } },
  { t: 'Activity heatmap', f: function () { return { n: 'last 7 days · brighter = more detections', h: heat(D.extra.heat) }; } },
  { t: 'Species per day', f: function () {
      var P = D.extra.perDay, v = [], i;
      for (i = 0; i < P.length; i++) { v.push(P[i].s); }
      var mx = maxOf(v);
      return { n: 'different species heard each day · last 30 days', h: chart({ n: v.length, bars: v, yl: [mx, Math.round(mx / 2), 0],
        xl: function (k) { return parseInt(P[k].d.slice(8), 10) + ' ' + MON[parseInt(P[k].d.slice(5, 7), 10) - 1]; }, every: 5 }) }; } },
  { t: 'Confidence spread', f: function () {
      var H = D.extra.confHist, mx = maxOf(H);
      return { n: 'detections by confidence · last 30 days', h: chart({ n: H.length, bars: H, yl: [fmt(mx), fmt(Math.round(mx / 2)), 0],
        xl: function (k) { return (65 + k * 5) + (k === 6 ? '%+' : '%'); }, every: 1,
        col: function (k) { var t = k / 6; return 'rgb(' + Math.round(229 - 150 * t) + ',' + Math.round(176 - 13 * t) + ',' + Math.round(98 + 8 * t) + ')'; } }) }; } },
  { t: 'Species discovery', f: function () {
      var d = D.extra.discovery.slice(-12), v = [], i;
      for (i = 0; i < d.length; i++) { v.push(d[i].cum); }
      var mx = maxOf(v);
      return { n: 'total species heard so far, by month', h: chart({ n: v.length, bars: v, yl: [mx, Math.round(mx / 2), 0],
        xl: function (k) { return MON[parseInt(d[k].m.slice(5, 7), 10) - 1] + ' ’' + d[k].m.slice(2, 4); }, every: 1 }) }; } },
  { t: 'Top birds today', f: function () { return { n: 'today · bar length = detections', h: hbars(D.todaySpecies.slice(0, 10)) }; } }
];
var ORDER = ['Activity by hour', 'Activity heatmap', 'Detections per day', 'Top birds today', 'Typical day vs today', 'Top 10 species',
  'Species per day', 'Weekly rhythm', 'Species per month', 'Confidence spread', 'Dawn chorus', 'After dark', 'Night calendar', 'Species discovery', 'Temperature & air today', 'Activity by temperature'];
CHARTS.sort(function (a, b) { return ORDER.indexOf(a.t) - ORDER.indexOf(b.t); });
// rows: {w | lab, v[]}; opt (optional): lw label width px, xl(k) axis text ('' for none). Default = 24 hour columns, weekday rows.
function heat(rows, opt) {
  var mx = 1, i, k, days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'], h = '<div class="hmw">', n = rows[0].v.length;
  var lw = opt ? 'style="width:' + opt.lw + 'px"' : '';
  for (i = 0; i < rows.length; i++) { for (k = 0; k < n; k++) { if (rows[i].v[k] > mx) { mx = rows[i].v[k]; } } }
  for (i = 0; i < rows.length; i++) {
    h += '<div class="hmr"><span ' + lw + '>' + esc(rows[i].lab || days[rows[i].w]) + '</span>';
    for (k = 0; k < n; k++) { h += '<i style="opacity:' + (rows[i].v[k] ? (0.15 + 0.85 * rows[i].v[k] / mx).toFixed(2) : 0.05) + '"></i>'; }
    h += '</div>';
  }
  h += '<div class="hmx"><span ' + lw + '></span>';
  for (k = 0; k < n; k++) { h += '<u>' + (opt ? (opt.xl(k) ? '<b>' + esc(opt.xl(k)) + '</b>' : '') : (k % 3 === 0 ? '<b>' + pad(k) + 'h</b>' : '')) + '</u>'; }
  return h + '</div></div>';
}
function showChart(i) {
  chartIdx = (i + CHARTS.length) % CHARTS.length;
  var c = CHARTS[chartIdx].f();
  $('ctitle').textContent = CHARTS[chartIdx].t;
  $('cnote').textContent = c.n;
  $('cbody').innerHTML = c.h;
  if (c.after) { c.after(); }
  $('cnum').textContent = (chartIdx + 1) + ' / ' + CHARTS.length;
  var d = '', k;
  for (k = 0; k < CHARTS.length; k++) { d += '<b data-i="' + k + '"' + (k === chartIdx ? ' class="on"' : '') + '></b>'; }
  $('cdots').innerHTML = d;
  var dots = $('cdots').querySelectorAll('b');
  for (k = 0; k < dots.length; k++) { dots[k].onclick = pickChart; }
}
function pickChart() {
  chartPause = new Date().getTime() + 40000;
  showChart(parseInt(this.getAttribute('data-i'), 10));
}
(function () {
  var sx = 0, sy = 0, box = $('chartbox');
  box.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; sy = e.touches[0].clientY; }, false);
  box.addEventListener('touchend', function (e) {
    var t = e.changedTouches[0], dx = t.clientX - sx, dy = t.clientY - sy;
    if (D && Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) {
      chartPause = new Date().getTime() + 40000;
      showChart(chartIdx + (dx < 0 ? 1 : -1));
    }
  }, false);
})();

/* ---------- sensor / loop ---------- */
function aqi(v) {
  var b = [[30, 'Good', '#4fa36a'], [60, 'Satisfactory', '#9bc25a'], [90, 'Moderate', '#e0c14f'],
           [120, 'Poor', '#e08a3c'], [250, 'Very poor', '#d0524a'], [9999, 'Severe', '#a0345a']];
  for (var i = 0; i < b.length; i++) { if (v <= b[i][0]) { return b[i]; } }
  return b[5];
}
// A single failed fetch keeps the last good reading on screen; "sensor offline" shows after 3 failures in a row.
var sensorFails = 0;
function sensorBad() { sensorFails++; if (sensorFails >= 3) { $('sensor').innerHTML = 'sensor offline'; } }
function loadSensor() {
  getJson(API + '?action=sensor', function (j) {
    if (j.status !== 'success') { sensorBad(); return; }
    sensorFails = 0;
    SENS = j;
    var a = aqi(j.pm25);
    $('sensor').innerHTML = '<span><b>' + Math.round(j.temp) + '°C</b></span><span><b>' + Math.round(j.hum) + '%</b> RH</span>' +
      '<span style="color:' + a[2] + '">&#9679; PM2.5 <b style="color:' + a[2] + '">' + Math.round(j.pm25) + '</b> ' + a[1] + '</span>' +
      '<span><b>' + Math.round(j.noise) + '</b> dB</span>';
  }, sensorBad);
}
function loadAll() {
  getJson(API + '?action=weather', function (j) {
    if (j.status !== 'success') { netFail++; paintListen(); return; }
    D = j;
    netFail = 0;
    paintListen();
    tick();
    renderTiles();
    renderHero();
    renderRotator();
    showChart(chartIdx);
    handleEvents(D.events);
    countBeep();
    moonAlert();
  }, function () { netFail++; paintListen(); });
}

/* ---------- photo viewer ---------- */
var viewerOn = false, vRec = null;
function openViewer(info) {
  viewerOn = true;
  stopAudio();
  $('viewer').className = 'on';
  $('vname').textContent = info.name;
  $('vsci').textContent = info.sci;
  $('vtags').innerHTML = info.tags;
  $('vstats').innerHTML = info.stats || '';
  $('vebird').style.display = 'none';
  $('vclock').innerHTML = '';
  getJson(API + '?action=clock&sci_name=' + encodeURIComponent(info.sci), function (j) {
    if (j.status !== 'success' || !viewerOn || $('vsci').textContent !== info.sci) { return; }
    var tot = 0, q;
    for (q = 0; q < 24; q++) { tot += j.clock[q]; }
    if (tot > 0) { $('vclock').innerHTML = '<div class="vsec">When it is heard</div><div class="vcn">by hour of day · last 90 days · shaded = 21:00–04:30</div>' + clockSvg(j.clock); wireClock($('vclock')); }
  });
  getJson(API + '?action=ebird&sci_name=' + encodeURIComponent(info.sci), function (j) {
    if (j.status === 'success' && viewerOn) { $('vebird').setAttribute('href', j.url); $('vebird').style.display = 'inline-block'; }
  });
  setImg($('vimg'), info.sci);
  var pool = facts[info.sci] || [], h = '';
  for (var k = 0; k < Math.min(8, pool.length); k++) { h += '<div class="fact">' + esc(pool[k]) + '</div>'; }
  $('vfacts').innerHTML = h;
  $('vinfo').scrollTop = 0;
  vRec = null;
  var sp = $('vspec');
  sp.style.display = 'none';
  var setRec = function (rec, stats) {
    vRec = rec;
    if (stats) { $('vstats').innerHTML = stats; }
    sp.style.display = '';
    sp.onerror = function () { sp.style.display = 'none'; };
    sp.setAttribute('src', recordingUrl(rec) + '.png');
  };
  if (info.rec) {
    setRec(info.rec, info.stats);
  } else {
    getJson(API + '?action=rec&sci_name=' + encodeURIComponent(info.sci), function (j) {
      if (j.status === 'success' && viewerOn) {
        setRec(j.rec, statsHtml([['Best recording', j.rec.Time.slice(0, 5), j.rec.Date],
          ['Confidence', Math.round(j.rec.Confidence * 100) + '%', 'of that detection']]));
      }
    });
  }
  loadBird(info.sci, info.name, function () {
    if (!viewerOn) { return; }
    setImg($('vimg'), info.sci);
    var p2 = facts[info.sci] || [], h2 = '';
    for (var m = 0; m < Math.min(8, p2.length); m++) { h2 += '<div class="fact">' + esc(p2[m]) + '</div>'; }
    $('vfacts').innerHTML = h2;
  });
}
function closeViewer() { viewerOn = false; stopAudio(); $('viewer').className = ''; }
$('hphoto').onclick = function () {
  if (!D || !D.latest) { return; }
  var b = D.latest;
  openViewer({ sci: b.Sci_Name, name: b.Com_Name, tags: heroRibs, rec: b, stats: eventStats(b, ago(b.ago), b.today_count) });
};
function statsHtml(cells) {
  var h = '';
  for (var i = 0; i < cells.length; i++) {
    h += '<div class="vst"><div class="k">' + cells[i][0] + '</div><div class="v">' + esc(String(cells[i][1])) + '</div><div class="s">' + esc(String(cells[i][2] || '')) + '</div></div>';
  }
  return h;
}
function eventStats(b, agoTxt, todayN) {
  var c = [['Heard', b.Time.slice(0, 5), agoTxt], ['Confidence', Math.round(b.Confidence * 100) + '%', 'of this detection']];
  if (todayN) { c.push(['Today', todayN + '×', 'detections']); }
  return statsHtml(c);
}
$('rphoto').onclick = function () {
  var i = findItem(selSci);
  if (i < 0) { return; }
  var it = items[i];
  openViewer({ sci: it.sci, name: it.name, tags: '<span class="tag ' + it.kind + '">' + esc(it.tag) + '</span>', rec: null, stats: '' });
};
$('hname').onclick = $('hphoto').onclick;
$('rname').onclick = $('rphoto').onclick;
// Swipe the rotator left/right for the next/previous bird.
(function () {
  var sx = 0, sy = 0, box = $('rbird');
  box.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; sy = e.touches[0].clientY; }, false);
  box.addEventListener('touchend', function (e) {
    var t = e.changedTouches[0], dx = t.clientX - sx, dy = t.clientY - sy;
    if (!items.length || Math.abs(dx) < 40 || Math.abs(dx) < Math.abs(dy)) { return; }
    pausedUntil = new Date().getTime() + 30000;
    rCount++;
    selectBird(items[(findItem(selSci) + (dx < 0 ? 1 : -1) + items.length) % items.length].sci);
  }, false);
})();
$('vplay').onclick = function () { playRec(vRec, $('vplay')); };
$('vclose').onclick = closeViewer;
$('viewer').onclick = function (e) { if (e.target === this) { closeViewer(); } };

/* ---------- dim + keep awake ---------- */
function setDim(on) {
  document.body.className = on ? 'dim' : '';
  $('bdim').className = 'sw' + (on ? ' on' : '');
  try { localStorage.setItem('bw_dim', on ? '1' : '0'); } catch (e) { /* private mode */ }
}
var dimOn = false;
try { dimOn = localStorage.getItem('bw_dim') === '1'; } catch (e) { dimOn = false; }
setDim(dimOn);
$('bdim').onclick = function () { dimOn = !dimOn; setDim(dimOn); };
// iOS 12 has no wake-lock API: a tiny looping silent video keeps the screen awake once started by a tap.
var keep = $('keep'), awake = false, wantAwake = false;
keep.muted = true;
function awakeUI(st) {
  $('bawake').className = 'sw' + (st === 'on' ? ' on' : st === 'bad' ? ' bad' : '');
  $('bawst').textContent = st === 'on' ? 'ON · screen stays awake' : st === 'bad' ? 'Failed' : 'Off · tap once after each launch';
}
function awakeFail(why) {
  awake = false; wantAwake = false; awakeUI('bad');
  if (why) { $('bawst').textContent = 'Failed (' + why + ')'; }
  setTimeout(function () { if (!wantAwake) { awakeUI('off'); } }, 6000);
}
// "playing" can fire without time moving; confirm the video clock really advances.
function awakeVerify() {
  var t0 = keep.currentTime;
  setTimeout(function () {
    if (!wantAwake) { return; }
    if (keep.paused || keep.currentTime === t0) { awakeFail('no play, state ' + keep.readyState + (keep.error ? ', err ' + keep.error.code : '')); }
    else { awakeUI('on'); }
  }, 1800);
}
keep.addEventListener('playing', function () { awake = true; }, false);
keep.addEventListener('error', function () { if (wantAwake) { awakeFail('video err ' + (keep.error ? keep.error.code : '?')); } }, false);
keep.addEventListener('pause', function () { if (wantAwake) { try { keep.play(); } catch (e) { /* retried on next tap */ } } }, false);
document.addEventListener('visibilitychange', function () { if (wantAwake && !document.hidden) { try { keep.play(); } catch (e) { /* ignore */ } } }, false);
$('bawake').onclick = function () {
  if (wantAwake) { wantAwake = false; awake = false; keep.pause(); awakeUI('off'); return; }
  wantAwake = true;
  $('bawst').textContent = 'Starting…';
  var pr;
  try { keep.muted = true; pr = keep.play(); } catch (e) { awakeFail('play error'); return; }
  if (pr && pr.catch) { pr.catch(function (e) { awakeFail(e && e.name ? e.name : 'blocked'); }); }
  awakeVerify();
};

/* ---------- weather + moon window ---------- */
var wxOn = false, wxData = null, fcData = null, fcAsked = false, SENS = null;
function wxm(k, v, s, c) {
  return '<div class="pim"><div><div class="k">' + k + '</div><div class="v"' + (c ? ' style="color:' + c + '"' : '') + '>' + v + '</div><div class="s">' + s + '</div></div></div>';
}
function wmo(c) { return c === 0 ? 'Clear' : c <= 2 ? 'Partly cloudy' : c === 3 ? 'Overcast' : c <= 48 ? 'Fog' : c <= 57 ? 'Drizzle' : c <= 67 ? 'Rain' : c <= 77 ? 'Snow' : c <= 82 ? 'Showers' : 'Thunderstorm'; }
function dewPt(t, h) { var g = Math.log(h / 100) + 17.62 * t / (243.12 + t); return 243.12 * g / (17.62 - g); }
function feels(t, h) { return t + 0.33 * (h / 100 * 6.105 * Math.exp(17.27 * t / (237.7 + t))) - 4; }
function lenTxt(m) { return Math.floor(m / 60) + ' h ' + pad(m % 60) + ' m'; }
function renderWx() {
  var w = wxData, s = SENS, c = w && w.cur ? w.cur : null, h = '', i;
  var t = s ? s.temp : (c ? c.temp : null), hu = s ? s.hum : (c ? c.hum : null), pm = s ? s.pm25 : (c ? c.pm25 : null);
  h += '<div class="wxs"><div class="pit">Your sensor</div>';
  if (t === null || hu === null) { h += '<div class="fact">Sensor not reporting.</div></div>'; }
  else {
    var a = aqi(pm), tr = w && w.trend !== null ? (w.trend > 0.3 ? '&uarr; ' : w.trend < -0.3 ? '&darr; ' : '&rarr; ') + (w.trend > 0 ? '+' : '') + w.trend + '° in 1 h' : '';
    h += '<div class="pig">' + wxm('Temperature', Math.round(t * 10) / 10 + '<small> °C</small>', tr || (w && w.min !== null ? 'today ' + Math.round(w.min) + '–' + Math.round(w.max) + '°' : '')) +
      wxm('Humidity', Math.round(hu) + '<small> %</small>', 'dew point ' + Math.round(dewPt(t, hu)) + '°') +
      wxm('PM2.5', Math.round(pm), a[1], a[2]) +
      wxm('Feels like', Math.round(feels(t, hu)) + '<small> °C</small>', w && w.min !== null ? 'today ' + Math.round(w.min) + '–' + Math.round(w.max) + '°' : '');
    if (s) { h += wxm('PM10', Math.round(s.pm10), 'coarse dust') + wxm('Noise', Math.round(s.noise) + '<small> dB</small>', s.noise < 45 ? 'quiet' : s.noise < 60 ? 'moderate' : 'loud'); }
    if (w && w.hasP && c && c.pressure !== null) { h += wxm('Pressure', Math.round(c.pressure) + '<small> hPa</small>', 'from your BME280'); }
    h += '</div>';
    if (w) {
      var rt = range(w.hourly.temp), rh = range(w.hourly.hum), cnt = 0;
      for (i = 0; i < 24; i++) { if (w.hourly.temp[i] !== null) { cnt++; } }
      if (cnt >= 2 && rt) {
        var lines = [{ v: w.hourly.temp, min: rt[0], max: rt[1], color: '#e5b062' }];
        if (rh) { lines.push({ v: w.hourly.hum, min: rh[0], max: rh[1], color: '#7fc0d6' }); }
        h += '<div class="s" style="font-size:10.5px;color:var(--mut);margin-top:4px">today by hour · temperature (amber) · humidity (blue)</div>' +
          chart({ n: 24, yl: [Math.round(rt[1]) + '°', Math.round((rt[0] + rt[1]) / 2) + '°', Math.round(rt[0]) + '°'], xl: function (k) { return pad(k) + 'h'; }, every: 3, lines: lines });
      }
    }
    var b = D && D.extra ? D.extra.tempBands : null, best = null;
    if (b && b.length && D.extra.tempHours >= 24) { for (i = 0; i < b.length; i++) { if (!best || b[i].avg > best.avg) { best = b[i]; } } }
    if (best) { h += '<div class="s" style="font-size:11.5px;margin-top:6px">Most bird activity so far: <b>' + best.lo + '–' + (best.lo + 4) + '°C</b> (' + best.avg + ' detections per hour)</div>'; }
    h += '</div>';
  }
  var m = w ? w.moon : (D ? D.moon : null), sn = w ? w.sun : null;
  if (m) {
    h += '<div class="wxs"><div class="pit">Sun &amp; moon</div><div class="pig">' +
      wxm('Moon', '<span style="font-size:24px;line-height:1">' + MOON[m.idx] + '</span>', esc(m.name) + ' · ' + m.lit + '% lit') +
      wxm('Moon age', m.age + '<small> days</small>', 'new moon cycle 29.5 d') +
      (m.nextNewTxt ? wxm('Next new moon', m.nextNewTxt, 'darkest skies') + wxm('Next full moon', m.nextFullTxt, 'brightest night') : '') + '</div>';
    if (sn) {
      h += '<div class="pig">' + wxm('Sunrise', sn.rise || '--', 'first light ' + (sn.dawn || '--')) + wxm('Sunset', sn.set || '--', 'dusk ' + (sn.dusk || '--')) +
        wxm('Day length', sn.len === null ? '--' : lenTxt(sn.len), sn.delta === null ? '' : (sn.delta >= 0 ? '+' : '') + sn.delta + ' min vs yesterday') + wxm('Solar noon', sn.noon || '--', 'sun highest') + '</div>';
    }
    h += '</div>';
  }
  h += '<div class="wxf"><div class="pit">Internet forecast · Open-Meteo</div><div class="note">Not your sensor. Fetched from the internet for your area (about 1 km) when this window opens.</div><div id="wxfc">' +
    (fcData ? fcHtml(fcData) : (fcAsked ? 'Loading forecast…' : '')) + '</div></div>';
  $('wxbody').innerHTML = h;
}
function fcHtml(f) {
  if (!f || f.status !== 'success') { return '<div class="fact">Forecast unavailable.</div>'; }
  var c = f.current, d = f.daily, h, i;
  h = '<div class="pig">' + wxm('Now', Math.round(c.temperature_2m) + '<small> °C</small>', 'feels ' + Math.round(c.apparent_temperature) + '°') +
    wxm('Wind', Math.round(c.wind_speed_10m) + '<small> km/h</small>', 'cloud ' + Math.round(c.cloud_cover) + '%') +
    wxm('Humidity', Math.round(c.relative_humidity_2m) + '<small> %</small>', 'rain now ' + c.precipitation + ' mm') +
    wxm('Pressure', Math.round(c.pressure_msl) + '<small> hPa</small>', 'sea level') + '</div><div class="wxd">';
  for (i = 0; i < d.time.length; i++) {
    var dt = new Date(+d.time[i].slice(0, 4), +d.time[i].slice(5, 7) - 1, +d.time[i].slice(8));
    h += '<div><b>' + (i === 0 ? 'Today' : DAYS[dt.getDay()]) + '</b>' + wmo(d.weather_code[i]) + '<br>' + Math.round(d.temperature_2m_min[i]) + '–' + Math.round(d.temperature_2m_max[i]) + '°C<br>rain ' + (d.precipitation_probability_max[i] === null ? '--' : d.precipitation_probability_max[i] + '%') + ' · UV ' + Math.round(d.uv_index_max[i]) + '</div>';
  }
  return h + '</div>';
}
function loadWx() {
  getJson(API + '?action=wx', function (j) { if (j.status === 'success') { wxData = j; } if (wxOn) { renderWx(); } });
}
function openWx() {
  wxOn = true; fcAsked = true; fcData = null;
  $('wxstat').className = 'on';
  renderWx();
  loadWx();
  getJson(API + '?action=forecast', function (j) { fcData = j; if (wxOn && $('wxfc')) { $('wxfc').innerHTML = fcHtml(j); } }, function () { if (wxOn && $('wxfc')) { $('wxfc').innerHTML = fcHtml(null); } });
}
function closeWx() { wxOn = false; $('wxstat').className = ''; }
$('sensor').onclick = openWx;
$('info').onclick = openWx;
$('wxclose').onclick = closeWx;
$('wxstat').onclick = function (e) { if (e.target === this) { closeWx(); } };
setInterval(function () { if (wxOn) { loadWx(); } }, 30000);

/* ---------- Tonight so far + night-hour clock ---------- */
var nightOn = false, nightData = null, nightSel = '', nightBusy = false;
function polar(r, deg) { var a = (deg - 90) * Math.PI / 180; return (160 + r * Math.cos(a)).toFixed(1) + ' ' + (160 + r * Math.sin(a)).toFixed(1); }
function sector(r0, r1, d0, d1) {
  var big = (d1 - d0) > 180 ? 1 : 0;
  return 'M' + polar(r1, d0) + ' A' + r1 + ' ' + r1 + ' 0 ' + big + ' 1 ' + polar(r1, d1) + ' L' + polar(r0, d1) + ' A' + r0 + ' ' + r0 + ' 0 ' + big + ' 0 ' + polar(r0, d0) + ' Z';
}
// 12:00 at the top, 00:00 at the bottom (hour h sits at h * 15 + 180 degrees, clockwise from the top).
function clockSvg(v) {
  var mx = maxOf(v), tot = 0, h, hit = '', s = '<svg viewBox="0 0 320 320"><path d="' + sector(52, 128, 495, 607.5) + '" fill="rgba(255,255,255,.07)"/>' +
    '<circle cx="160" cy="160" r="52" fill="none" stroke="var(--line)"/><circle cx="160" cy="160" r="128" fill="none" stroke="var(--line)"/>';
  for (h = 0; h < 24; h++) {
    tot += v[h];
    if (v[h] > 0) { s += '<path d="' + sector(52, 52 + 76 * v[h] / mx, h * 15 + 180.8, h * 15 + 194.2) + '" fill="var(--acc)"/>'; }
    hit += '<path class="hit" data-h="' + h + '" data-c="' + v[h] + '" d="' + sector(52, 128, h * 15 + 180, h * 15 + 195) + '" fill="rgba(0,0,0,0)"><title>' + pad(h) + ':00 · ' + v[h] + ' detections</title></path>';
    if (h % 3 === 0) {
      var p = polar(142, h * 15 + 180).split(' ');
      s += '<text x="' + p[0] + '" y="' + p[1] + '" text-anchor="middle" dominant-baseline="middle" font-size="11" fill="var(--mut)">' + pad(h) + '</text>';
    }
  }
  return s + '<text class="ckn" data-t="' + fmt(tot) + '" x="160" y="154" text-anchor="middle" font-size="22" font-weight="600" fill="var(--txt)">' + fmt(tot) + '</text><text class="ckl" x="160" y="173" text-anchor="middle" font-size="10" fill="var(--mut)">in 90 days · tap an hour</text>' + hit + '</svg>';
}
// Tap (or hover) an hour wedge: the centre shows that hour's detection count.
function wireClock(box) {
  var p = box.querySelectorAll('path.hit'), i, show = function () {
    var svg = this.parentNode, h = +this.getAttribute('data-h');
    svg.querySelector('.ckn').textContent = fmt(this.getAttribute('data-c'));
    svg.querySelector('.ckl').textContent = 'at ' + pad(h) + ':00–' + pad(h) + ':59';
  };
  for (i = 0; i < p.length; i++) { p[i].onclick = show; p[i].onmouseover = show; }
}
function renderNight() {
  var j = nightData, e = $('blisten'), i, h = '';
  var st = e.getElementsByTagName('b')[0].textContent;
  if (!j || j.status !== 'success') { $('nightsub').textContent = j ? 'No sunrise or sunset for this place today.' : 'Loading…'; return; }
  $('nighthead').textContent = j.live ? 'Tonight so far' : 'Last night';
  $('nightsub').innerHTML = '<span style="color:' + (e.className === 'ok' ? '#4fa36a' : e.className === 'warn' ? '#e5b062' : e.className === 'bad' ? '#d0524a' : 'var(--mut)') + '">&#9679; ' + esc(st) + '</span> · ' +
    'since sunset ' + j.since + (j.live ? '' : ' until sunrise ' + j.until) + ' · <b>' + j.total + '</b> detections · <b>' + j.species.length + '</b> species';
  if (!nightSel || !j.clock[nightSel]) {
    nightSel = '';
    for (i = 0; i < j.chips.length; i++) { if (/lapwing/i.test(j.chips[i])) { nightSel = j.chips[i]; break; } }
    if (!nightSel && j.chips.length) { nightSel = j.chips[0]; }
  }
  for (i = 0; i < j.species.length; i++) {
    var r = j.species[i];
    h += '<div class="nr' + (r.name === nightSel ? ' sel' : '') + '" data-n="' + esc(r.name) + '"><span>' + esc(r.name) + '</span><b>' + r.c + '</b><em>' + r.last + ' · ' + Math.round(r.conf * 100) + '%</em></div>';
  }
  var lst = $('nightlist'), keep = lst.scrollTop;
  lst.innerHTML = h || '<div class="fact">Nothing heard yet tonight.</div>';
  lst.scrollTop = keep;
  var rows = lst.querySelectorAll('.nr');
  for (i = 0; i < rows.length; i++) { rows[i].onclick = pickNight; }
  var c = '';
  for (i = 0; i < j.chips.length; i++) { c += '<u data-n="' + esc(j.chips[i]) + '"' + (j.chips[i] === nightSel ? ' class="sel"' : '') + '>' + esc(j.chips[i]) + '</u>'; }
  $('nightchips').innerHTML = c;
  var ch = $('nightchips').querySelectorAll('u');
  for (i = 0; i < ch.length; i++) { ch[i].onclick = pickNight; }
  if (nightSel && j.clock[nightSel]) {
    $('nightcname').innerHTML = '<b>' + esc(nightSel) + '</b> · by hour of day · shaded = 21:00–04:30';
    $('nightclock').innerHTML = clockSvg(j.clock[nightSel]);
    wireClock($('nightclock'));
  } else { $('nightcname').textContent = ''; $('nightclock').innerHTML = ''; }
}
function pickNight() { nightSel = this.getAttribute('data-n'); renderNight(); }
function loadNight() {
  if (nightBusy) { return; }
  nightBusy = true;
  getJson(API + '?action=tonight', function (j) { nightBusy = false; nightData = j; if (nightOn) { renderNight(); } }, function () { nightBusy = false; });
}
function openNight() { nightOn = true; $('nightstat').className = 'on'; renderNight(); loadNight(); }
function closeNight() { nightOn = false; $('nightstat').className = ''; }
$('bnight').onclick = openNight;
$('nightclose').onclick = closeNight;
$('nightstat').onclick = function (e) { if (e.target === this) { closeNight(); } };
setInterval(function () { if (nightOn) { loadNight(); } }, 20000);

/* ---------- Raspberry Pi status window ---------- */
var PI_COL = ['#4fa36a', '#e5b062', '#d0524a'], piOn = false, piLast = 0, piBusy = false;
function lv(v, okLim, warnLim) { return v < okLim ? 0 : (v < warnLim ? 1 : 2); }
function piMetric(k, v, lvl, pct, sub) {
  return '<div class="pim"><div><div class="k">' + k + '</div><div class="v" style="color:' + PI_COL[lvl] + '">' + v + '</div>' +
    (pct === null ? '' : '<div class="pib"><i style="width:' + Math.max(2, Math.min(100, pct)) + '%;background:' + PI_COL[lvl] + '"></i></div>') +
    '<div class="s">' + sub + '</div></div></div>';
}
function upTxt(s) { var d = Math.floor(s / 86400), h = Math.floor(s % 86400 / 3600); return d > 0 ? d + ' d ' + h + ' h' : h + ' h ' + Math.floor(s % 3600 / 60) + ' m'; }
function renderPi(j) {
  var m = [], worst = 0, notes = [], L;
  function add(name, lvl, html) { m.push(html); if (lvl > worst) { worst = lvl; } if (lvl > 0) { notes.push(name); } }
  L = j.temp === null ? 0 : lv(j.temp, 65, 75);
  add('temperature', L, piMetric('Temperature', j.temp === null ? '–' : j.temp.toFixed(1) + '°C', L, j.temp === null ? null : (j.temp - 30) / 55 * 100, 'throttles near 80°C'));
  var ap = j.mem.total ? j.mem.avail / j.mem.total * 100 : 0;
  L = ap >= 20 ? 0 : (ap >= 10 ? 1 : 2);
  add('memory', L, piMetric('Memory free', j.mem.avail + ' MB', L, ap, 'of ' + j.mem.total + ' MB (' + Math.round(ap) + '%)'));
  var su = j.mem.swapTotal ? (j.mem.swapTotal - j.mem.swapFree) / j.mem.swapTotal * 100 : 0;
  L = lv(su, 60, 85);
  add('swap', L, piMetric('Swap used', (j.mem.swapTotal - j.mem.swapFree) + ' MB', L, su, 'of ' + j.mem.swapTotal + ' MB (slow SD card)'));
  var lp = j.load[0] / j.cores;
  L = lp < 0.7 ? 0 : (lp < 1 ? 1 : 2);
  add('CPU load', L, piMetric('CPU load', j.load[0].toFixed(2), L, lp * 100, '5 min ' + j.load[1].toFixed(2) + ' · 15 min ' + j.load[2].toFixed(2) + ' · ' + j.cores + ' cores'));
  var du = j.disk.total ? (j.disk.total - j.disk.free) / j.disk.total * 100 : 0;
  L = lv(du, 80, 92);
  add('disk', L, piMetric('Disk used', Math.round(du) + '%', L, du, j.disk.free + ' GB free of ' + j.disk.total + ' GB'));
  if (j.wifi) {
    L = j.wifi.dbm >= -67 ? 0 : (j.wifi.dbm >= -80 ? 1 : 2);
    add('Wi-Fi signal', L, piMetric('Wi-Fi signal', j.wifi.dbm + ' dBm', L, Math.min(100, j.wifi.quality / 70 * 100), (L === 0 ? 'strong' : L === 1 ? 'fair: can drop out' : 'weak') + ' · quality ' + j.wifi.quality + '/70'));
  } else { m.push(piMetric('Wi-Fi signal', '–', 0, null, 'wired or unknown')); }
  var th = j.throttled, tn = [];
  if (th !== null) {
    if (th & 1) { tn.push('under-voltage'); } if (th & 2) { tn.push('frequency capped'); } if (th & 4) { tn.push('throttled'); } if (th & 8) { tn.push('temp limit'); }
    L = (th & 15) ? 2 : ((th & 0xF0000) ? 1 : 0);
    add('power', L, piMetric('Power', L === 0 ? 'OK' : (L === 1 ? 'Past issue' : 'Problem'), L, null, L === 0 ? 'no under-voltage' : (tn.length ? tn.join(', ') : 'since boot: low voltage or throttle')));
  } else { m.push(piMetric('Power', '–', 0, null, 'unknown')); }
  m.push(piMetric('Uptime', upTxt(j.uptime), 0, null, (j.mhz ? j.mhz + ' MHz CPU' : '')));
  var tp = '<div class="pit">Biggest memory users</div>', i, mx = 1;
  for (i = 0; i < j.top.length; i++) { if (j.top[i].mb > mx) { mx = j.top[i].mb; } }
  for (i = 0; i < j.top.length; i++) { tp += '<div class="pir"><span>' + esc(j.top[i].name) + '</span><b>' + j.top[i].mb + ' MB</b></div>'; }
  var sv = '<div class="pit">Services</div>';
  for (i = 0; i < j.services.length; i++) {
    sv += '<div class="pir"><u style="background:' + (j.services[i].ok ? PI_COL[0] : PI_COL[2]) + '"></u><span>' + esc(j.services[i].name) + '</span><b>' + (j.services[i].ok ? 'running' : 'STOPPED') + '</b></div>';
    if (!j.services[i].ok) { worst = 2; notes.push(j.services[i].name + ' stopped'); }
  }
  $('pibody').innerHTML = '<div class="pig">' + m.join('') + '</div><div class="pi2"><div>' + tp + '</div><div>' + sv + '</div></div>';
  $('pisum').innerHTML = worst === 0 ? '<span style="color:' + PI_COL[0] + '">All good.</span> Updated every 5 s while this window is open.' :
    '<span style="color:' + PI_COL[worst] + '">Keep an eye on: ' + esc(notes.join(', ')) + '.</span>';
  $('bpi').getElementsByTagName('i')[0].style.background = PI_COL[worst];
  $('bsetdot').style.display = worst ? 'block' : 'none';
  $('bsetdot').style.background = PI_COL[worst];
}
var piData = null, piFails = 0, netFail = 0, piFull = 0, restarting = false;
function loadPi(full) {
  if (piBusy) { return; }
  piBusy = true;
  getJson(API + '?action=pi' + (full ? '' : '&lite=1'), function (j) {
    piBusy = false;
    var now = new Date().getTime();
    piLast = now;
    if (j.status !== 'success') { piFails++; paintListen(); return; }
    piFails = 0;
    piData = j;
    if (full) { piFull = now; renderPi(j); }
    paintListen();
  }, function () { piBusy = false; piFails++; if (piOn) { $('pisum').textContent = 'Could not read Pi status.'; } paintListen(); });
}
// Header pill: is the Pi really listening? Needs both services running and fresh audio chunks.
function paintListen() {
  var cls = '', txt = '', i, svc = {}, j = piData, e = $('blisten');
  if (netFail >= 2 || piFails >= 2) { cls = 'bad'; txt = 'No connection'; }
  else if (!j) { cls = ''; txt = 'Checking…'; }
  else {
    for (i = 0; i < j.services.length; i++) { svc[j.services[i].name] = j.services[i].ok; }
    if (!svc.Recording || !svc.Analysis) { cls = 'bad'; txt = 'Not listening'; }
    else if (j.listenAge === null || j.listenAge > 300) { cls = 'bad'; txt = 'No audio'; }
    else if (j.listenAge > 120) { cls = 'warn'; txt = 'Audio delayed'; }
    else if (j.temp !== null && j.temp >= 70) { cls = 'warn'; txt = 'Listening · hot'; }
    else if (j.mem.total && j.mem.avail / j.mem.total < 0.1) { cls = 'warn'; txt = 'Listening · low memory'; }
    else if (j.throttled !== null && (j.throttled & 15)) { cls = 'warn'; txt = 'Listening · power'; }
    else { cls = 'ok'; txt = 'Listening'; }
  }
  e.className = cls;
  e.getElementsByTagName('b')[0].textContent = txt;
}
function restartUI(step) {
  var b = $('pirst');
  if (restarting) { b.innerHTML = '<span>Restarting… the dashboard reconnects by itself in about 2 minutes.</span>'; return; }
  if (step === 1) {
    b.innerHTML = '<span>Restart the whole Pi? Listening stops for about 2 minutes.</span><button id="pirno">Cancel</button><button id="piryes" class="go">Yes, restart</button>';
    $('pirno').onclick = function () { restartUI(0); };
    $('piryes').onclick = function () {
      var x = new XMLHttpRequest();
      x.open('POST', API + '?action=reboot', true);
      x.setRequestHeader('X-Requested-With', 'bw');
      x.onreadystatechange = function () {
        if (x.readyState !== 4) { return; }
        if (x.status === 200) { restarting = true; restartUI(0); } else { b.innerHTML = '<span>Restart failed (' + x.status + ').</span><button id="pirbtn">Restart Pi</button>'; $('pirbtn').onclick = function () { restartUI(1); }; }
      };
      x.send('');
    };
  } else {
    b.innerHTML = '<span></span><button id="pirbtn">Restart Pi</button>';
    $('pirbtn').onclick = function () { restartUI(1); };
  }
}
$('bpi').onclick = function () { closeSet(); piOn = true; $('pistat').className = 'on'; restartUI(0); loadPi(true); };
function closePi() { piOn = false; $('pistat').className = ''; }
$('piclose').onclick = closePi;
$('pistat').onclick = function (e) { if (e.target === this) { closePi(); } };
setInterval(function () {
  var n = new Date().getTime();
  if (piOn) { loadPi(true); } else if (n - piLast >= 20000) { loadPi(n - piFull >= 60000); }
}, 5000);
loadPi(true);

/* ---------- alerts: bubbles + chimes ---------- */
var alertsOn = true, soundOn = true, seenEv = {}, evFirst = true, actx = null;
function lsGet(k, d) { try { var v = localStorage.getItem(k); return v === null ? d : v === '1'; } catch (e) { return d; } }
function lsSet(k, on) { try { localStorage.setItem(k, on ? '1' : '0'); } catch (e) { /* private mode */ } }
alertsOn = lsGet('bw_alerts', true);
soundOn = lsGet('bw_sound', true);
function unlockAudio() {
  try {
    var AC = window.AudioContext || window.webkitAudioContext;
    if (!AC) { return; }
    if (!actx) { actx = new AC(); }
    if (actx.state === 'suspended') { actx.resume(); }
  } catch (e) { /* no audio */ }
}
document.addEventListener('touchstart', unlockAudio, false);
document.addEventListener('click', unlockAudio, false);
var EV_ORDER = ['rare', 'new', 'return', 'season'];
var EV_LABEL = { rare: 'Rare visitor', 'new': 'New species', 'return': 'Returning', season: 'Season’s first' };
var EV_NOTES = { rare: [784, 1047, 1319], 'new': [523, 659, 784], 'return': [440, 659], season: [659, 988] };
function topKind(kinds) {
  for (var i = 0; i < EV_ORDER.length; i++) { if (kinds.indexOf(EV_ORDER[i]) >= 0) { return EV_ORDER[i]; } }
  return 'new';
}
function chime(kind) {
  if (!soundOn || !actx || actx.state !== 'running') { return; }
  var notes = EV_NOTES[kind] || EV_NOTES['new'], t = actx.currentTime + 0.02;
  for (var i = 0; i < notes.length; i++) {
    var o = actx.createOscillator(), g = actx.createGain(), s = t + i * 0.16;
    o.type = 'sine';
    o.frequency.value = notes[i];
    g.gain.setValueAtTime(0.0001, s);
    g.gain.exponentialRampToValueAtTime(0.22, s + 0.02);
    g.gain.exponentialRampToValueAtTime(0.0001, s + 0.55);
    o.connect(g);
    g.connect(actx.destination);
    o.start(s);
    o.stop(s + 0.6);
  }
}
function showBubble(ev) {
  var k = topKind(ev.kinds), labels = [], i;
  for (i = 0; i < ev.kinds.length; i++) { labels.push(EV_LABEL[ev.kinds[i]]); }
  var box = $('bubbles'), el = document.createElement('div');
  el.className = 'bub ' + k;
  el.innerHTML = '<div class="bk">' + esc(labels.join(' · ')) + '</div><div class="bn">' + esc(ev.name) + '</div>' +
    '<div class="bm">' + esc(ev.time) + ' · ' + Math.round(ev.conf * 100) + '% confidence · tap for details</div><u>&times;</u>';
  var kill = function () { if (el.parentNode) { el.parentNode.removeChild(el); } };
  el.onclick = function () {
    kill();
    var tg = '';
    for (var j = 0; j < ev.kinds.length; j++) { tg += '<span class="tag ' + ev.kinds[j] + '">' + esc(EV_LABEL[ev.kinds[j]]) + '</span> '; }
    openViewer({ sci: ev.sci, name: ev.name, tags: tg, rec: ev, stats: eventStats(ev, 'just now', 0) });
  };
  el.getElementsByTagName('u')[0].onclick = function (e) { if (e && e.stopPropagation) { e.stopPropagation(); } kill(); };
  box.appendChild(el);
  while (box.children.length > 3) { box.removeChild(box.firstChild); }
  setTimeout(kill, 9000);
  chime(k);
}
function handleEvents(list) {
  if (!list) { return; }
  for (var i = list.length - 1; i >= 0; i--) {
    var ev = list[i];
    if (seenEv[ev.key]) { continue; }
    seenEv[ev.key] = 1;
    if (!evFirst && alertsOn) { showBubble(ev); }
  }
  evFirst = false;
}
function alertUI() {
  $('balert').className = 'sw' + (alertsOn ? ' on' : '');
  $('bsound').className = 'sw' + (soundOn ? ' on' : '') + (alertsOn ? '' : ' off');
  $('bbeep').className = 'sw' + (beepOn ? ' on' : '');
  $('bmoon').className = 'sw' + (moonOn ? ' on' : '') + (alertsOn ? '' : ' off');
}
$('brefresh').onclick = function () { location.reload(); };
$('bset').onclick = function () { $('setstat').className = 'on'; };
function closeSet() { $('setstat').className = ''; }
$('setclose').onclick = closeSet;
$('setstat').onclick = function (e) { if (e.target === this) { closeSet(); } };
// Detection beep: n short beeps (max 3) when the day's detection count has grown since the last poll.
var beepOn = lsGet('bw_beep', false), moonOn = lsGet('bw_moon', true), lastCount = null;
function beep(n) {
  if (!beepOn || !actx || actx.state !== 'running') { return; }
  for (var i = 0; i < n; i++) {
    var o = actx.createOscillator(), g = actx.createGain(), s = actx.currentTime + 0.02 + i * 0.15;
    o.type = 'sine';
    o.frequency.value = 1100;
    g.gain.setValueAtTime(0.0001, s);
    g.gain.exponentialRampToValueAtTime(0.2, s + 0.01);
    g.gain.exponentialRampToValueAtTime(0.0001, s + 0.1);
    o.connect(g);
    g.connect(actx.destination);
    o.start(s);
    o.stop(s + 0.12);
  }
}
function countBeep() {
  var n = D.today.detections;
  if (lastCount !== null && n > lastCount) { beep(Math.min(n - lastCount, 3)); }
  lastCount = n;
}
// Moon alert: one bubble per new-moon or full-moon day, remembered in localStorage.
function moonAlert() {
  if (!moonOn || !alertsOn || (D.moon.idx !== 0 && D.moon.idx !== 4)) { return; }
  var d = new Date(), key = d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()) + ':' + D.moon.idx, seen = '';
  try { seen = localStorage.getItem('bw_moonseen') || ''; } catch (e) { /* private mode */ }
  if (seen === key) { return; }
  try { localStorage.setItem('bw_moonseen', key); } catch (e) { /* private mode */ }
  var full = D.moon.idx === 4, box = $('bubbles'), el = document.createElement('div');
  el.className = 'bub new';
  el.innerHTML = '<div class="bk">Moon</div><div class="bn">' + MOON[D.moon.idx] + (full ? ' Full moon today' : ' New moon today') + '</div>' +
    '<div class="bm">' + (full ? 'Bright night ahead' : 'Darkest skies of the month') + '</div><u>&times;</u>';
  var kill = function () { if (el.parentNode) { el.parentNode.removeChild(el); } };
  el.onclick = kill;
  box.appendChild(el);
  setTimeout(kill, 12000);
  chime('new');
}
$('bbeep').onclick = function () {
  beepOn = !beepOn; lsSet('bw_beep', beepOn); alertUI();
  if (beepOn) { unlockAudio(); setTimeout(function () { beep(1); }, 150); }
};
$('bmoon').onclick = function () { moonOn = !moonOn; lsSet('bw_moon', moonOn); alertUI(); };
$('balert').onclick = function () {
  alertsOn = !alertsOn; lsSet('bw_alerts', alertsOn); alertUI();
  if (!alertsOn) { $('bubbles').innerHTML = ''; }
};
$('bsound').onclick = function () {
  soundOn = !soundOn; lsSet('bw_sound', soundOn); alertUI();
  if (soundOn) { unlockAudio(); setTimeout(function () { chime('new'); }, 150); }
};
alertUI();
// Console helper to preview a bubble: bwTest('rare')
window.bwTest = function (kind) {
  var b = (D && D.latest) || { Com_Name: 'Test Bird', Sci_Name: 'Corvus splendens', Date: '', Time: '12:00:00', Confidence: 0.8, File_Name: '' };
  showBubble({ kinds: [kind || 'new'], name: b.Com_Name, sci: b.Sci_Name, time: b.Time.slice(0, 5), conf: b.Confidence, Date: b.Date, Time: b.Time, Com_Name: b.Com_Name, Confidence: b.Confidence, File_Name: b.File_Name });
};

/* ---------- touch scrolling + auto-scroll ---------- */
var scr = { rfacts: { touch: 0, hold: 0, end: false } };
$('rfacts').addEventListener('touchstart', function () { scr.rfacts.touch = new Date().getTime(); }, false);
var SCROLLABLE = { rlistA: 1, rlistB: 1, rfacts: 1, vinfo: 1, picard: 1, setcard: 1, wxcard: 1, nightlist: 1, nightchips: 1 };
document.addEventListener('touchmove', function (e) {
  var n = e.target;
  while (n && n !== document.body) { if (SCROLLABLE[n.id]) { return; } n = n.parentNode; }
  e.preventDefault();
}, { passive: false });

setInterval(function () {
  var l = $('rfacts'), s = scr.rfacts, max = l.scrollHeight - l.clientHeight;
  if (viewerOn || new Date().getTime() - s.touch < 15000 || max <= 0) { return; }
  if (s.hold > 0) { s.hold--; return; }
  if (l.scrollTop >= max - 1) {
    if (!s.end) { s.end = true; s.hold = 60; return; }
    l.scrollTop = 0; s.end = false; s.hold = 60; return;
  }
  l.scrollTop += 1;
}, 50);
setInterval(tick, 15000);
setInterval(loadAll, 20000);
setInterval(loadSensor, 30000);
setInterval(function () {
  if (!D) { return; }
  hfIdx++;
  paintHeroFact();
}, 15000);
setInterval(function () {
  if (!D || !items.length || viewerOn) { return; }
  if (new Date().getTime() < pausedUntil) { paintRcount(); return; }
  rCount++;
  selectBird(items[(findItem(selSci) + 1) % items.length].sci);
}, 12000);
setInterval(function () {
  if (D && new Date().getTime() > chartPause) { showChart(chartIdx + 1); }
}, 20000);
tick();
loadSensor();
loadAll();
</script>
</body>
</html>
