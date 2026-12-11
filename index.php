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
#bl{margin-right:0}
#loc{font-size:9.5px;line-height:11px;letter-spacing:2.2px;text-transform:uppercase;color:var(--mut);margin-top:1px;white-space:nowrap}
#loc:empty{display:none}
#brand{line-height:20px;font-family:Georgia,serif;font-size:20px;letter-spacing:2.5px;color:var(--acc);transition:color 1.5s;white-space:nowrap}
#info{margin-left:12px;font-size:13px;color:var(--mut);white-space:nowrap}
#info b{color:var(--txt);font-weight:600}
#sp{flex:1}
#sensor{font-size:11.5px;color:var(--mut);margin-right:8px;white-space:nowrap}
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
.tile.last{margin-right:0}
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
.ri .n{flex:1;min-width:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;padding-right:4px}
.ri .m{font-size:10px;color:var(--mut);margin-left:6px;white-space:nowrap}
.ri.sel{background:var(--line);color:var(--acc);font-weight:600}
.ri.two{height:auto;min-height:25px;flex-wrap:wrap;padding-top:3px;padding-bottom:3px}
.ri.two .n{flex:1 1 calc(100% - 14px);white-space:normal;overflow:visible}
.ri.two .m{flex:0 0 100%;margin:0 0 0 14px}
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
.srow.off{opacity:.45;cursor:default}
#tmore{display:none}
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
#viewer{position:fixed;left:0;top:0;right:0;bottom:0;background:rgba(0,0,0,.8);display:none;z-index:70}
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
.tile,#chartbox{cursor:pointer}
#dbstat{position:fixed;left:0;top:0;right:0;bottom:0;background:rgba(0,0,0,.75);display:none;z-index:60}
#dbstat.on{display:block}
#dbcard{position:absolute;left:50%;top:50%;width:900px;margin-left:-450px;max-height:94%;-webkit-transform:translateY(-50%);transform:translateY(-50%);background:var(--card);border:1px solid var(--line);border-radius:16px;padding:16px 20px 14px;overflow-y:auto;-webkit-overflow-scrolling:touch}
#dbhead{font-family:Georgia,serif;font-size:24px;padding-right:40px}
#dbsub{font-size:12.5px;color:var(--mut);margin:3px 0 10px}
#dbclose{position:absolute;right:12px;top:10px;width:34px;height:34px;border-radius:17px;border:0;background:var(--line);color:var(--txt);font-size:18px;cursor:pointer;-webkit-appearance:none}
#dbcard .cw{height:250px}
#dbcard .cw .yax,#dbcard .b u span,#dbcard .bi i em{font-size:11px}
#dbcard .hmw{height:250px}
#dbcard .hmr span,#dbcard .hmx u b{font-size:11px}
#dbcard .hr{height:30px}
#dbcard .hr span,#dbcard .hr s{font-size:12.5px}
#dbcard .hr div{height:6px}
#dbcard .hax{font-size:11px}
.dbv{font-size:46px;font-weight:600;color:var(--acc);line-height:1.15;margin:4px 0 2px}
.dbs{font-size:14px;color:var(--mut);margin-bottom:6px}
.dbl{display:flex;margin:14px -8px 0}
.dbl>div{flex:1;margin:0 8px}
.dbt{font-size:13px;line-height:1.45;color:#cdd6c8}
.dbr{display:flex;align-items:center;margin:0 0 10px}
.dbr i{flex:1}
.dbq{font-size:13px;color:var(--mut);background:none;border:1px solid var(--line);border-radius:16px;padding:7px 12px;margin-right:8px;cursor:pointer;-webkit-appearance:none;font-family:inherit}
.dbq.on{background:var(--acc);color:#10170f;border-color:var(--acc)}
#dblife{max-height:330px;overflow-y:auto;-webkit-overflow-scrolling:touch;border-top:1px solid var(--line)}
.lfr{cursor:pointer;padding-right:10px}
.lfr b{width:60px}
.dwr b.up{color:#6fcf8a}
.dwr b.dn{color:#e08a3c}
.dbb{font-size:13px;color:var(--mut);background:none;border:1px solid var(--line);border-radius:16px;padding:8px 14px;margin-right:8px;cursor:pointer;-webkit-appearance:none;font-family:inherit}
.dbb.on{background:var(--acc);color:#10170f;border-color:var(--acc)}
.dbb.off{opacity:.3;cursor:default}
#dbcmp{margin-right:0}
.dbc{font-size:12.5px;color:var(--mut);margin-top:8px}
.dbc b{color:var(--txt);font-weight:600}
.dbc b.up{color:#6fcf8a}
.dbc b.dn{color:#e08a3c}
.dbld{font-size:14px;color:var(--mut);padding:90px 0;text-align:center}
.dbst{display:flex;margin:0 -4px 12px}
.dbst div{flex:1;margin:0 4px;padding:10px 12px;background:rgba(255,255,255,.04);border:1px solid var(--line);border-radius:10px}
.dbst b{display:block;font-size:22px;font-weight:600;color:var(--acc)}
.dbst span{display:block;font-size:11.5px;color:var(--mut);margin-top:2px}
.dbh{font-size:13px;color:var(--mut);margin:16px 0 6px;text-transform:uppercase;letter-spacing:.06em}
.dbg{display:flex;margin:0 -8px}
.dbg>div{flex:1;margin:0 8px;min-width:0}
.dwr{display:flex;align-items:center;font-size:13px;padding:5px 0;border-bottom:1px solid var(--line)}
.dwr b{width:46px;color:var(--acc);font-weight:600}
.dwr span{flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.dwr em{font-style:normal;color:var(--mut);font-size:12px;margin-left:8px}
.dwr.pre b{color:#e5b062}
.dbi{font-size:13.5px;line-height:1.5;color:#cdd6c8;margin:4px 0}
#dbcard .dbs2 .cw{height:170px}
#dbcard .b,#dbcard .hmr i{cursor:pointer}
#dbro{color:#cdd6c8;min-height:18px}
#dbpick{max-height:230px;overflow-y:auto;-webkit-overflow-scrolling:touch;border:1px solid var(--line);border-radius:10px;margin:0 0 10px}
.dbp{display:flex;padding:10px 12px;font-size:14px;border-bottom:1px solid var(--line);cursor:pointer}
.dbp span{margin-left:auto;color:var(--mut)}
.dbp.on{color:var(--acc);font-weight:600}
#dbbird{max-width:260px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.dbi:before{content:"\2022\00a0";color:var(--acc)}
#dbnav{position:absolute;top:10px;right:56px}
#dbnav button{font-size:15px;color:var(--mut);background:none;border:1px solid var(--line);border-radius:14px;width:34px;height:30px;margin-left:6px;cursor:pointer;-webkit-appearance:none}
#dbpos{font-size:12px;color:var(--mut);margin-right:4px}
/* ---- phones: portrait up to 700 px wide, or any screen under 500 px tall (phone on its side). One scrolling column; the iPad layout above is untouched. ---- */
@media (max-width:700px),(max-height:500px){
html,body{height:auto;overflow:auto;overflow-x:hidden}
#app{position:static;display:block;padding:8px}
#top{height:auto;flex-wrap:wrap;padding-bottom:4px}
#top>*{order:4}
#top{justify-content:center;text-align:center}
#top #bl{order:1;flex:1 1 100%;margin:0}
#top #brand{font-size:18px;letter-spacing:2px}
#top #info{order:2;flex:1 1 100%;margin:4px 0 0;white-space:normal}
#top #sensor{order:3;flex:1 1 100%;margin:4px 0 2px;white-space:normal}
#sp{display:none}
.hbtn{font-size:12px;padding:7px 12px;margin:4px 3px 0}
#blisten{margin:4px 3px 0;font-size:12px;padding:6px 11px 6px 9px}
#tiles{height:auto;flex-wrap:wrap;margin:0 -6px 2px 0}
.tile{flex:0 0 calc(50% - 6.5px);height:62px;margin:0 6px 6px 0}
.tile.last{margin-right:6px}
#tiles:not(.open) .tile.more{display:none}
#tmore{display:block;flex:0 0 calc(100% - 6px);margin:0 6px 6px 0;padding:9px;font-size:13px;color:var(--mut);background:none;border:1px solid var(--line);border-radius:10px;-webkit-appearance:none;cursor:pointer}
#main{display:block}
#hero{width:auto;margin:0 0 8px;display:block}
#hphoto{height:62vw;min-height:220px}
#hfact{height:auto;max-height:80px}
#right{display:block}
#rot{display:block;overflow:visible}
#rbird{display:block;padding:10px}
#rphoto{height:56vw;min-height:200px;flex:none}
#rhead{flex-wrap:wrap}
#rname{font-size:20px;white-space:normal;margin-bottom:4px}
#rfacts{height:auto;max-height:150px}
#rside{width:auto;border-left:0;border-top:1px solid var(--line);display:block}
#rsA{max-height:none;display:block}
#rsB{display:block}
.rl{height:170px;flex:none}
.ri{height:32px;font-size:13px}
.ri.two{height:auto;min-height:32px}
#chartbox{height:auto;margin-top:8px;padding:8px 10px 12px}
.hd{height:auto;min-height:16px;flex-wrap:wrap}
#bubbles{left:8px;right:8px;top:8px;width:auto}
/* windows become full-screen sheets */
#dbcard,#nightcard,#wxcard,#setcard,#picard{left:0;top:0;width:100%;height:100%;max-height:100%;margin:0;-webkit-transform:none;transform:none;border-radius:0;border:0;overflow-y:auto;-webkit-overflow-scrolling:touch;padding:14px 14px 20px}
#dbclose,#nightclose,#wxclose,#piclose,#setclose,#vclose{width:40px;height:40px;border-radius:20px}
#dbhead{font-size:20px;padding-right:150px}
#nighthead,#wxhead,#pihead{font-size:20px}
#dbnav{right:60px;top:12px}
#dbnav button{width:40px;height:36px}
#dbsub{font-size:12px}
.dbr{flex-wrap:wrap}
.dbb,.dbq{margin-bottom:6px;padding:8px 12px}
.dbl,.dbg,.dbst,.pi2,#nightcols{display:block;margin-left:0;margin-right:0}
.dbl>div,.dbg>div,.dbst div{margin:0 0 12px}
.pi2>div+div{margin-left:0;margin-top:10px}
#nightL{width:auto;margin:0 0 12px}
#nightlist{height:auto;max-height:260px}
#nightclock svg{width:220px;height:220px}
.pim{width:50%}
.wxd{flex-wrap:wrap}
.wxd>div{flex:0 0 calc(33.33% - 8px)}
#dbcard .cw{height:210px}
#dbcard .hmw{height:210px}
#dblife{max-height:48vh}
#dbpick{max-height:36vh}
.dbv{font-size:38px}
.dbld{padding:50px 0}
#dbbird{max-width:150px}
.dwr em{max-width:48%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.srow{padding:13px 0}
/* bird viewer */
#vcard{left:0;right:0;top:0;bottom:0;border-radius:0;flex-direction:column}
#vphoto{flex:none;height:36%}
#vinfo{width:auto;flex:1;min-height:0;padding:14px 14px 20px}
#vname{font-size:26px}
}
@media (min-width:701px) and (max-height:500px){
#hphoto{height:55vh}
#rphoto{height:50vh}
.tile{flex:0 0 calc(25% - 6.5px)}
#dbcard,#nightcard,#wxcard,#setcard,#picard{padding-left:24px;padding-right:24px}
.rl{height:150px}
}
</style>
</head>
<body>
<div id="app">
  <div id="top">
    <div id="bl"><div id="brand">BIRD WEATHER</div><div id="loc"></div></div><div id="info"></div><div id="sp"></div>
    <div id="sensor"></div>
    <button id="brefresh" class="hbtn" title="Refresh page">&#8635;</button><button id="ball" class="hbtn">All birds</button><button id="bset" class="hbtn">Settings<i id="bsetdot"></i></button><button id="bnight" class="hbtn">Night</button><span id="blisten"><i></i><b>Checking…</b></span>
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
  <div class="srow"><span>Every detection<small>Bubble for each bird heard, up to 3 at a time</small></span><button id="bevery" class="sw"></button></div>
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
<div id="dbstat"><div id="dbcard"><button id="dbclose">&#10005;</button><div id="dbnav"><span id="dbpos"></span><button id="dbprev">&#8249;</button><button id="dbnext">&#8250;</button></div><div id="dbhead"></div><div id="dbsub"></div><div id="dbbody"></div></div></div>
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
  lastTiles = tiles;
  for (var i = 0; i < tiles.length; i++) {
    var x = tiles[i];
    h += '<div class="tile' + (i === 2 || i === 4 || i === 6 || i === 7 ? ' more' : '') + (i === 7 ? ' last' : '') + '" data-i="' + i + '"><div class="tl">' + esc(x[0]) + '</div><div class="tv' + (x[3] ? ' t' : '') + '">' + esc(x[1]) +
      '</div><div class="ts">' + esc(x[2]) + '</div></div>';
  }
  var op = $('tiles').className.indexOf('open') >= 0;
  $('tiles').innerHTML = h + '<button id="tmore">' + (op ? 'Fewer' : 'More') + '</button>';
  $('tmore').onclick = function () { var t = $('tiles'), o = t.className.indexOf('open') < 0; t.className = o ? 'open' : ''; this.textContent = o ? 'Fewer' : 'More'; };
}
function tick() {
  var d = new Date();
  var s = '<b>' + DAYS[d.getDay()] + ' ' + d.getDate() + ' ' + MON[d.getMonth()] + '</b> &middot; <b>' + pad(d.getHours()) + ':' + pad(d.getMinutes()) + '</b>';
  if (D) { s += ' &middot; ' + MOON[D.moon.idx] + ' ' + D.moon.name; $('loc').textContent = (D.location ? D.location + ' · ' : '') + D.season; }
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
// A name the details would cut off: put the details under the name. Runs after the selected row turns bold, the name has 4px right padding as a margin for font differences.
function fitRows() {
  var rw = $('rot').querySelectorAll('.ri'), nm, i;
  for (i = 0; i < rw.length; i++) { rw[i].className = rw[i].className.replace(' two', ''); }
  for (i = 0; i < rw.length; i++) {
    nm = rw[i].querySelector('.n');
    if (nm.clientWidth && nm.scrollWidth > nm.clientWidth) { rw[i].className += ' two'; }
  }
}
function selectBird(sci, keepScroll) {
  selSci = sci;
  var rows = $('rot').querySelectorAll('.ri'), sel = null, i;
  for (i = 0; i < rows.length; i++) {
    var on = rows[i].getAttribute('data-sci') === sci;
    rows[i].className = rows[i].className.replace(' sel', '') + (on ? ' sel' : '');
    if (on) { sel = rows[i]; }
  }
  fitRows();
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
function hbars(rows, unit) {
  var mx = 1, i, h = '<div class="hb">';
  for (i = 0; i < rows.length; i++) { if (rows[i].c > mx) { mx = rows[i].c; } }
  for (i = 0; i < rows.length; i++) {
    h += '<div class="hr"><span>' + (i + 1) + '. ' + esc(rows[i].name) + '</span><s>' + fmt(rows[i].c) + '</s><div style="width:' + (rows[i].c / mx * 100) + '%"></div></div>';
  }
  return h + '</div><div class="hax"><span>0</span><span>' + fmt(Math.round(mx / 2)) + '</span><span>' + fmt(mx) + ' ' + (unit || 'detections') + '</span></div>';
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
        xl: function (k) { return b[k].lo + '–' + (b[k].lo + 2) + '°'; }, every: b.length > 7 ? 2 : 1 }) }; } },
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
  { t: 'Top birds today', f: function () { return { n: 'today · bar length = detections', h: hbars(D.todaySpecies.slice(0, 10)) }; } },
  { t: 'Activity by air quality', f: function () { return asyncSmall('aband', bandSmall); } },
  { t: 'Season tracker', f: function () { return asyncSmall('seen', seenSmall); } },
  { t: 'Night calls by moon phase', f: function () { return asyncSmall('moon', moonSmall); } },
  { t: 'Day around sunrise', f: function () { return asyncSmall('rel', relSmall); } },
  { t: 'Species mix by air quality', f: function () { return asyncSmall('aspecies', aspSmall); } },
  { t: 'All birds heard', f: function () { return asyncSmall('life', lifeSmall); } },
  { t: 'Air vs birds, day by day', f: function () { return asyncSmall('aday', adaySmall); } },
  { t: 'Cleanest vs smokiest day', f: function () { return asyncSmall('acmp', acmpSmall); } },
  { t: 'Activity by humidity', f: function () { return asyncSmall('hband', bandSmall); } }
];
var ORDER = ['Activity by hour', 'Activity heatmap', 'Detections per day', 'Top birds today', 'Typical day vs today', 'Top 10 species',
  'Species per day', 'Weekly rhythm', 'Species per month', 'Confidence spread', 'Dawn chorus', 'After dark', 'Night calendar', 'Species discovery', 'All birds heard', 'Temperature & air today', 'Activity by temperature',
  'Activity by air quality', 'Species mix by air quality', 'Air vs birds, day by day', 'Cleanest vs smokiest day', 'Activity by humidity', 'Night calls by moon phase', 'Day around sunrise', 'Season tracker'];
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

/* ---------- data box window: tap the chart box or a top tile ---------- */
var dbOn = false, dbKind = '', dbIdx = 0, lastTiles = [];
// [what it shows, how to read it, did you know] per chart title
var LEARN = {
  'Activity by hour': ['Detections BirdNET logged in each hour of today. The highlighted bar is the current hour.',
    'Tall bars are busy hours. Most songbirds are loudest at dawn and again before dusk, so expect two humps with a quiet middle.',
    'Dawn song is loud and frequent because the air is calm and sound carries far. It also tells rivals and mates that the singer is alive and holding a territory.'],
  'Activity heatmap': ['Detections for the last 7 days: one row per weekday, one column per hour. Brighter squares mean more detections.',
    'Look for bright vertical stripes: hours that are busy every day. A dark stripe in the middle of the day is the usual midday lull.',
    'Many birds are most active around dawn and dusk, when the light is dim, the air is cool and the day is less hot.'],
  'Detections per day': ['The total number of detections on each of the last 30 days.',
    'Spikes can mean a lively day, migration or one loud bird repeating itself. Dips often follow heavy rain, strong wind or a stretch when recording was off.',
    'Rain and wind cut bird song and add noise that makes BirdNET less sure, so wet and windy days look quieter than they really were.'],
  'Top birds today': ['The birds detected most often so far today. Bar length shows detections.',
    'The count is how often a bird was heard, not how many birds there are. One bird singing from a perch can score hundreds.',
    'Birds with a loud, repeated call often win this list, even when quieter birds are more numerous.'],
  'Typical day vs today': ['Bars show your 30-day average for each hour. The line shows today so far.',
    'When the line sits above the bars, that hour is busier than usual. Below the bars means quieter than usual.',
    'Birds follow the light, not the clock, so the busy hours slide earlier or later through the year as sunrise moves.'],
  'Top 10 species': ['Your most detected species since this station started recording.',
    'Longer bars are birds heard more often. Local residents dominate because they are here every day, while migrants and rare visitors are heard only for a short time.',
    'Detections measure how vocal and how close a bird is, as well as how common it is, so loud birds rank higher than shy ones.'],
  'Species per day': ['How many different species were heard on each of the last 30 days.',
    'Higher bars are days with more variety. Bars rising over several weeks often mean new arrivals or the start of a breeding season.',
    'In spring and autumn, migrating birds stop over to rest and feed, so variety usually jumps in those weeks.'],
  'Weekly rhythm': ['Average detections for each weekday over the last 8 weeks.',
    'Differences are usually small. Birds do not know what day it is, so peaks mostly come from human noise, recording gaps and chance.',
    'Traffic and weekday noise can hide quiet calls, so a weekend that looks busier may simply be quieter around the microphone.'],
  'Species per month': ['The number of different species heard in each of the last 12 months.',
    'Peaks show the months with the most variety. Compare the same month across years once there is enough history.',
    'Migration and breeding seasons add species. Winter visitors arrive in autumn and leave in spring, so they show up in some months only.'],
  'Confidence spread': ['BirdNET gives each detection a confidence score. Bars group detections by score, starting at 65%. Amber bars are lower scores, green bars are higher.',
    'A tall green side means clear, strong calls. A heavy amber side means many faint or noisy detections, which are more likely to be wrong.',
    'The score is not the chance of being right. For a surprising bird, play the clip and look at the spectrogram before you believe it.'],
  'Dawn chorus': ['Each dot is the time of the first bird heard after 04:00 on one day. The dashed line is sunrise.',
    'A dot below the dashed line means a bird was heard before sunrise. Tap a dot in the small box to see which bird it was.',
    'Studies show birds with bigger eyes tend to start singing earlier, because they can see better in dim light.'],
  'After dark': ['Species heard between 21:00 and 04:30 across all time, with the number of nights each was heard.',
    'Longer bars mean more night detections. Compare the number of nights to tell regular night birds from one-off visitors.',
    'Owls and nightjars call at night, and many migrating birds fly after dark and give short flight calls as they pass overhead.'],
  'Night calendar': ['One row per night bird, one column per night for the last 30 nights. A bright square means that bird was heard that night.',
    'A solid bright row is a resident night bird. Isolated squares are occasional visitors or passing migrants.',
    'A night belongs to the evening it starts on, so a call at 02:00 counts for the evening before.'],
  'Species discovery': ['The running total of different species you have heard, month by month.',
    'A steep climb means many new species. A flat stretch means you have already heard most of the birds around.',
    'Every list of local birds slows down over time. The last few species take the longest to find, and most come during migration.'],
  'Temperature & air today': ['Your sensor readings for today: temperature (amber), humidity (blue) and PM2.5 dust (red, dashed). Tap a dot in the small box for another hour.',
    'Each line has its own scale, so read its shape rather than its height. The note above the chart gives the real values.',
    'Heavy rain and strong wind quiet many birds, so a sudden change in this chart often explains a quiet spell in the detections.'],
  'Activity by temperature': ['Average detections per hour in each 2 °C temperature band, from your sensor history.',
    'A tall bar is a temperature at which birds are most active. Treat it as a hint until it has several weeks of data.',
    'Insects, the main food of many small birds, are more active in warmth, so insect-eating birds tend to follow the temperature.'],
  'Activity by air quality': ['How busy the birds were in each air-quality band (the same bands as the PM2.5 label in the header), compared with a normal hour of the same time of day.',
    '100 (dashed line) means as busy as usual for that hour. Above 100 is busier, below is quieter. Air is usually worst at night, so each hour is compared with its own clock hour. A band with under 3 hours of readings is shown dim.',
    'Birds breathe very efficiently, which makes them sensitive to dirty air. Canaries were once taken into coal mines for exactly this reason.'],
  'Season tracker': ['Birds that have gone quiet: every species ordered by how long since it was last heard, with the days it has been heard on in total.',
    'Top of the list is the bird missing the longest. A bird that was heard on many days and then stopped has probably left for the season; a bird heard on only one or two days may just have passed through.',
    'Many garden birds are resident all year, while others arrive for winter or summer, so a bird going quiet for a few weeks is often migration, not a fault.'],
  'Night calls by moon phase': ['The average number of night detections (21:00–04:30) on nights in each moon phase: new, crescent, quarter, gibbous and full.',
    'Each bar is the average per night, so a phase with fewer nights is not at a disadvantage. The number of nights behind each bar is under the chart. A bar with under 3 nights is dim and not reliable.',
    'Some night birds are said to call more under a bright moon, and others to hide. It takes many weeks of nights, and weather, season and migration all change the counts as well.'],
  'Day around sunrise': ['Detections in half-hour steps from 2 hours before sunrise to 12 hours after it, using each day\'s own sunrise time.',
    'The left edge of the "rise" mark is sunrise. Lining days up on sunrise, not on the clock, keeps the dawn chorus sharp as the seasons change the sunrise time. The dashed line is the period before.',
    'Most birds start singing in the dark, about an hour before sunrise, and the chorus is usually loudest in the first hour of light.'],
  'Species mix by air quality': ['For each of the most-heard birds: how much more or less active it was in poor air (PM2.5 above 90) than in cleaner air, compared hour of day by hour of day.',
    'A green + means the bird was busier than usual in poor air, an amber − means quieter. Index 100 is a normal hour for that bird. A bird needs 3 hours of readings in each kind of air and 10 detections to appear.',
    'Some birds simply sing at the hours when smog is thickest, such as cold still mornings, so a link does not always mean the air bothers them.'],
  'All birds heard': ['Every species BirdNET has identified, with how often it was heard and the first and last day it was heard.',
    'Sort by most heard, newest or oldest first, or A–Z. Pick a range to see only the birds heard in it. Tap a bird to open its photo, facts and when it is heard.',
    'The newest names near the top of Newest first are your latest additions. A bird heard once is worth listening to again: a single detection is the likeliest kind to be a mistake.'],
  'Air vs birds, day by day': ['Each day’s average PM2.5 (bars, coloured by air band) next to the number of bird detections that day (yellow line).',
    'Look for smoggy days, where the bars are red or purple, and see whether the yellow line dips on the same days. Days with few hours of readings are less reliable.',
    'Winter smog often settles on calm, cold mornings, the same conditions in which many birds sing most.'],
  'Cleanest vs smokiest day': ['The hour-by-hour detections on the cleanest day (green bars) and on the smokiest day (red line) of the range.',
    'If the red line sits below the green bars, birds were quieter on the smoky day. Only days with at least 6 hours of readings are compared.',
    'Two days are only a small sample: weather, season and a single noisy bird can all change a day. Come back when the log is longer.'],
  'Activity by humidity': ['How busy the birds were in each 10% humidity band, compared with a normal hour of the same time of day.',
    '100 (dashed line) means as busy as usual for that hour. Damp mornings are often quieter for flying insects, and so for the birds that hunt them.',
    'Humidity and temperature move together through the day, so read this next to Activity by temperature.']
};
// same order as the tiles
var LEARNT = [
  ['How many bird sounds BirdNET identified today so far, and how that compares with the same time yesterday.',
    'Higher than yesterday means a busier day so far. Early in the day the numbers are small, so compare again later.',
    'One bird calling again and again adds many detections, so this counts sounds, not birds.'],
  ['The number of different species heard today, and the total you have ever heard.',
    'Today’s number is normally small next to the all-time total. A high number means a varied day.',
    'The all-time total keeps growing slowly. New species come mainly in the migration seasons.'],
  ['The hour of today with the most detections.',
    'It is usually soon after sunrise. A busiest hour in the middle of the day often means one bird called for a long time.',
    'Many birds peak in the first hours after sunrise, when the air is calm and sound carries well.'],
  ['The species detected most often today.',
    'It shows who was most vocal, not who is most common. A loud bird near the microphone usually wins.',
    'Birds with a loud, repeated call often win, even when quieter birds are more numerous.'],
  ['The time and species of the first detection of the day after 04:00.',
    'It follows sunrise through the year. A detection well before sunrise is an early singer or a night bird.',
    'Studies show birds with bigger eyes tend to start singing earlier, because they can see better in dim light.'],
  ['Among the birds heard today, the one with the fewest detections ever.',
    'A low all-time count means a rare visitor or a new arrival. Open the bird to play the clip and check the spectrogram.',
    'Rare detections deserve a second listen: a low-confidence match on an unusual bird is the likeliest kind of mistake.'],
  null,
  ['Species heard on every one of the last 7 days.',
    'A longer list means a stable local community. A shrinking list can mean birds are leaving or moving elsewhere.',
    'These are mostly residents that stay all year, as opposed to migrants that visit for weeks or months.']
];
function dbLearn(a) {
  if (!a) { return ''; }
  return '<div class="dbl"><div><div class="vsec">What this shows</div><div class="dbt">' + esc(a[0]) + '</div></div>' +
    '<div><div class="vsec">How to read it</div><div class="dbt">' + esc(a[1]) + '</div></div>' +
    '<div><div class="vsec">Did you know</div><div class="dbt">' + esc(a[2]) + '</div></div></div>';
}
// Charts that have a date range: m = server metric, r = ranges that make sense, def = range on open,
// ov:false = no dashed previous-period line, unit = what is counted, note = extra words under the title.
var DM = {
  'Activity by hour': { sp: 1, m: 'hour', r: ['today', '7', '30', '90', 'all'], def: 'today', note: 'added up for each hour of the day' },
  'Activity heatmap': { sp: 1, m: 'heat', r: ['7', '30', '90', 'all'], def: '7', ov: false, note: 'brighter = more detections' },
  'Detections per day': { sp: 1, m: 'day', r: ['7', '30', '90', 'all'], def: '30', note: 'long ranges are grouped by month' },
  'Typical day vs today': { m: 'typical', r: ['7', '30', '90', 'all'], def: '30', ov: false, note: 'bars: average per hour · line: today so far' },
  'Species per day': { m: 'spday', r: ['7', '30', '90', 'all'], def: '30', unit: 'species', note: 'different species heard' },
  'Weekly rhythm': { sp: 1, m: 'weekday', r: ['30', '90', 'all'], def: '90', note: 'average per weekday' },
  'Species per month': { m: 'month', r: ['90', 'all'], def: 'all', ov: false, unit: 'species', note: 'different species heard each month' },
  'Confidence spread': { sp: 1, m: 'conf', r: ['today', '7', '30', '90', 'all'], def: '30', note: 'grouped by confidence' },
  'Top birds today': { m: 'top', r: ['today', '7', '30', '90', 'all'], def: 'today', ov: false, note: 'bar length = detections' },
  'Top 10 species': { m: 'top', r: ['today', '7', '30', '90', 'all'], def: 'all', ov: false, note: 'bar length = detections' },
  'After dark': { m: 'dark', r: ['7', '30', '90', 'all'], def: 'all', ov: false, note: 'heard 21:00–04:30 · bar length = detections' },
  'Night calendar': { m: 'ncal', r: ['7', '30', '90'], def: '30', ov: false, unit: 'nights', note: 'top 5 night callers · brighter = more calls' },
  'Temperature & air today': { m: 'sens', r: ['today', '7', '30', 'all'], def: 'today', ov: false, unit: 'sensor readings', note: 'sensor log only goes back as far as it has been running' },
  'Activity by temperature': { m: 'tband', r: ['7', '30', 'all'], def: 'all', ov: false, unit: 'detections per hour', note: 'per 2 °C band' },
  'Activity by air quality': { m: 'aband', r: ['7', '30', 'all'], def: 'all', ov: false, unit: 'activity index', note: '100 = a normal hour for the time of day' },
  'Season tracker': { m: 'seen', r: ['all'], def: 'all', ov: false, unit: 'species', note: 'longest quiet first · tap a bird to open it' },
  'Night calls by moon phase': { m: 'moon', r: ['30', '90', 'all'], def: 'all', ov: false, unit: 'calls per night', note: 'night = 21:00–04:30' },
  'Day around sunrise': { m: 'rel', r: ['today', '7', '30', '90', 'all'], def: '30', unit: 'detections', note: 'half-hour steps, sunrise = the "rise" mark' },
  'Species mix by air quality': { m: 'aspecies', r: ['7', '30', 'all'], def: 'all', ov: false, unit: 'activity index', note: 'poor air (PM2.5 above 90) against cleaner air' },
  'All birds heard': { m: 'life', r: ['today', '7', '30', '90', 'all'], def: 'all', ov: false, unit: 'species', note: 'tap a bird to open it' },
  'Air vs birds, day by day': { m: 'aday', r: ['7', '30', 'all'], def: 'all', ov: false, unit: 'detections', note: 'bars: PM2.5 · line: detections' },
  'Cleanest vs smokiest day': { m: 'acmp', r: ['7', '30', 'all'], def: 'all', ov: false, unit: 'detections', note: 'green bars: cleanest day · red line: smokiest day' },
  'Activity by humidity': { m: 'hband', r: ['7', '30', 'all'], def: 'all', ov: false, unit: 'activity index', note: '100 = a normal hour for the time of day' },
  'Dawn chorus': { m: 'dawn', r: ['7', '30', '90', 'all'], def: '30', ov: false, unit: 'first bird of each day', note: '' },
  'Species discovery': { m: 'disc', r: ['all'], def: 'all', ov: false, unit: 'species', note: 'total species heard so far, by month' }
};
(function () { for (var i = 0; i < CHARTS.length; i++) { CHARTS[i].dm = DM[CHARTS[i].t]; } })();
// Top tiles (index = tile order): each opens the window with the chart that explains it.
function tm(base, def) { var o = {}, k; for (k in base) { o[k] = base[k]; } if (def) { o.def = def; } return o; }
var TM = {
  0: tm(DM['Detections per day'], '7'),
  1: tm(DM['Species per day'], '30'),
  2: tm(DM['Activity by hour'], '7'),
  3: tm(DM['Top birds today'], 'today'),
  4: tm(DM['Dawn chorus'], '30'),
  5: { m: 'rare', r: ['today', '7', '30', '90', 'all'], def: 'today', ov: false, unit: 'species', note: 'rarest first · by all-time detections' },
  7: { m: 'reg', r: ['7', '30', '90'], def: '7', ov: false, unit: 'species', note: 'most days heard first' }
};
var RNG = [['today', 'Today'], ['7', '7 days'], ['30', '30 days'], ['90', '90 days'], ['all', 'All time']];
var WDN = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
var dbRange = '30', dbCmp = true, dbData = null, dbReq = 0, dbFail = false;
function dbCfg() { return dbKind === 'chart' ? CHARTS[dbIdx].dm : (TM[dbIdx] || null); }
function dmy(s, y) { return parseInt(s.slice(8), 10) + ' ' + MON[parseInt(s.slice(5, 7), 10) - 1] + (y ? ' ’' + s.slice(2, 4) : ''); }
function dbNote(cfg, j) {
  var T = { today: 'today', '7': 'last 7 days', '30': 'last 30 days', '90': 'last 90 days', all: 'all time' };
  var y = j.from.slice(0, 4) !== j.to.slice(0, 4);
  return (cfg.sp && dbSci ? dbSciName + ' · ' : '') + (cfg.unit || 'detections') + ' · ' + T[j.r] + ' · ' + (j.from === j.to ? dmy(j.to, 0) : dmy(j.from, y) + ' – ' + dmy(j.to, y)) + (cfg.note ? ' · ' + cfg.note : '');
}
function dbRangeRow(cfg) {
  var h = '<div class="dbr">', i, r;
  for (i = 0; i < RNG.length; i++) {
    r = RNG[i][0];
    h += '<button class="dbb' + (r === dbRange ? ' on' : '') + (cfg.r.indexOf(r) < 0 ? ' off' : '') + '" data-r="' + r + '">' + RNG[i][1] + '</button>';
  }
  h += '<i></i>';
  if (cfg.sp) { h += '<button id="dbbird" class="dbb' + (dbSci ? ' on' : '') + '">' + esc(dbSci ? dbSciName : 'All birds') + ' ▾</button>'; }
  if (cfg.ov !== false) { h += '<button id="dbcmp" class="dbb' + (dbCmp ? ' on' : '') + '" style="margin-left:8px">Compare</button>'; }
  h += '</div>';
  if (cfg.sp && dbPickOpen) {
    h += '<div id="dbpick"><div class="dbp' + (dbSci ? '' : ' on') + '" data-s="">All birds</div>';
    if (!dbSpecies) { h += '<div class="dbp">Loading…</div>'; }
    else { for (i = 0; i < dbSpecies.length; i++) { h += '<div class="dbp' + (dbSpecies[i].sci === dbSci ? ' on' : '') + '" data-s="' + esc(dbSpecies[i].sci) + '" data-n="' + esc(dbSpecies[i].name) + '">' + esc(dbSpecies[i].name) + '<span>' + fmt(dbSpecies[i].c) + '</span></div>'; } }
    h += '</div>';
  }
  return h;
}
var dbSci = '', dbSciName = '', dbPickOpen = false, dbSpecies = null;
function dbSpeciesLoad() {
  if (dbSpecies) { return; }
  getJson(API + '?action=species', function (j) { if (j.status === 'success') { dbSpecies = j.list; if (dbOn) { renderDb(); } } });
}
/* ---- Dawn chorus window ---- */
var dbDay = '', dbDayData = null, dbDReq = 0;
function dbDayLoad(d) {
  var req = ++dbDReq;
  dbDay = d; dbDayData = null;
  renderDb();
  getJson(API + '?action=dawnday&d=' + d, function (x) {
    if (req !== dbDReq || !dbOn) { return; }
    dbDayData = x.status === 'success' ? x : null;
    renderDb();
  }, function () { if (req === dbDReq && dbOn) { dbDayData = null; renderDb(); } });
}
function dawnPick(j) {
  var i, ok = false;
  for (i = 0; i < j.days.length; i++) { if (j.days[i].d === dbDay) { ok = true; } }
  if (ok) { return; }
  for (i = j.days.length - 1; i >= 0; i--) { if (j.days[i].f !== null) { dbDayLoad(j.days[i].d); return; } }
}
function dayName(s) {
  return DAYS[new Date(+s.slice(0, 4), +s.slice(5, 7) - 1, +s.slice(8)).getDay()] + ' ' + parseInt(s.slice(8), 10) + ' ' + MON[parseInt(s.slice(5, 7), 10) - 1];
}
function relMin(m) { var r = Math.round(Math.abs(m)); return r === 0 ? 'at sunrise' : r + ' min ' + (m < 0 ? 'before' : 'after') + ' sunrise'; }
function dawnHtml(j) {
  var d = j.days, w = [], f = [], s = [], i, sum = 0, pre = 0, e = null, l = null, off = [], h, lo, hi, rf, marks = [], n = d.length, bn = j.bins, pk = 0, mx, ins = [], a1 = 0, a2 = 0, half, q, c;
  for (i = 0; i < n; i++) {
    f.push(d[i].f); s.push(d[i].s);
    if (d[i].f === null || d[i].s === null) { continue; }
    w.push(d[i]); off.push(d[i].f - d[i].s); sum += d[i].f - d[i].s;
    if (d[i].f < d[i].s) { pre++; }
    if (!e || d[i].f < e.f) { e = d[i]; }
    if (!l || d[i].f > l.f) { l = d[i]; }
  }
  rf = range(f.concat(s));
  if (!w.length || !rf) { return '<div class="dbld">Not enough data in this range yet.</div>'; }
  lo = Math.floor(rf[0] / 30) * 30; hi = Math.ceil(rf[1] / 30) * 30;
  for (i = 0; i < n; i++) {
    if (f[i] === null) { continue; }
    marks.push({ i: i, v: f[i], min: lo, max: hi, sel: d[i].d === dbDay, label: (n <= 30 && s[i] - f[i] >= 45) ? d[i].n : '' });
  }
  h = '<div class="dbst"><div><b>' + (sum / w.length < 0 ? '−' : '+') + Math.abs(Math.round(sum / w.length)) + ' min</b><span>average first bird vs sunrise</span></div>' +
    '<div><b>' + e.t + '</b><span>earliest · ' + dmy(e.d, 0) + '</span></div><div><b>' + l.t + '</b><span>latest · ' + dmy(l.d, 0) + '</span></div>' +
    '<div><b>' + Math.round(pre / w.length * 100) + '%</b><span>of mornings a bird sang before sunrise</span></div></div>';
  h += '<div class="dbch">' + chart({ n: n, yl: [hm(hi), hm((lo + hi) / 2), hm(lo)], every: Math.max(1, Math.ceil(n / 8)), marks: marks,
    xl: function (k) { return parseInt(d[k].d.slice(8), 10) + ' ' + MON[parseInt(d[k].d.slice(5, 7), 10) - 1]; },
    lines: [{ v: s, min: lo, max: hi, color: '#e5b062', dash: 1 }, { v: f, min: lo, max: hi, color: 'var(--acc)' }] }) + '</div>';
  h += '<div class="dbc">solid = first bird of the day · dashed = sunrise · lower = earlier · tap a dot to see that morning</div>';
  // selected morning + who sings first
  h += '<div class="dbg"><div><div class="dbh">' + (dbDay ? dayName(dbDay) + ' · birds in order of arrival' : 'Morning') + '</div>';
  if (dbDayData && dbDayData.d === dbDay) {
    if (!dbDayData.list.length) { h += '<div class="dbc">No birds heard that morning.</div>'; }
    for (i = 0; i < dbDayData.list.length; i++) {
      q = dbDayData.list[i];
      h += '<div class="dwr' + (q.m < dbDayData.s ? ' pre' : '') + '"><b>' + q.t + '</b><span>' + esc(q.n) + '</span><em>' + (dbDayData.s === null ? '' : (q.m - dbDayData.s < 0 ? '−' : '+') + Math.abs(q.m - dbDayData.s) + ' min') + '</em></div>';
    }
  } else { h += '<div class="dbc">' + (dbDay ? 'Loading…' : 'Tap a dot above.') + '</div>'; }
  h += '</div><div><div class="dbh">Who sings first</div>';
  h += j.first.length ? hbars(j.first, 'mornings') : '<div class="dbc">No data.</div>';
  h += '</div></div>';
  // chorus shape: detections by time relative to sunrise
  mx = maxOf(bn);
  for (i = 0; i < bn.length; i++) { if (bn[i] > bn[pk]) { pk = i; } }
  h += '<div class="dbh">Chorus shape · detections by time from sunrise</div><div class="dbs2">' + chart({ n: 18, bars: bn, max: mx, yl: [fmt(mx), fmt(Math.round(mx / 2)), 0], every: 2,
    xl: function (k) { var v = k * 15 - 90; return v === 0 ? 'sunrise' : (v > 0 ? '+' : '−') + Math.abs(v) + 'm'; },
    col: function (k) { return k < 6 ? '#e5b062' : 'var(--acc)'; } }) + '</div>' + RO;
  // live sentences
  ins.push('On average the first bird is heard ' + relMin(sum / w.length) + ' (' + w.length + ' mornings).');
  ins.push(pre ? 'A bird sang before sunrise on ' + pre + ' of ' + w.length + ' mornings.' : 'No bird was heard before sunrise in this range.');
  if (j.first.length) { ins.push(j.first[0].name + ' is first on ' + j.first[0].c + ' of ' + w.length + ' mornings (' + Math.round(j.first[0].c / w.length * 100) + '%).'); }
  q = pk * 15 - 90;
  ins.push('The chorus is loudest ' + (q >= 0 ? 'from ' + q + ' to ' + (q + 15) + ' min after sunrise' : q + 15 <= 0 ? 'from ' + Math.abs(q + 15) + ' to ' + Math.abs(q) + ' min before sunrise' : 'around sunrise') + '.');
  ins.push('Earliest start: ' + e.t + ' on ' + dmy(e.d, 0) + ' (' + e.n + '), ' + relMin(e.f - e.s) + '.');
  if (w.length >= 14) {
    half = Math.floor(off.length / 2);
    for (i = 0; i < half; i++) { a1 += off[i]; }
    for (i = half; i < off.length; i++) { a2 += off[i]; }
    c = a2 / (off.length - half) - a1 / half;
    ins.push(Math.abs(c) < 3 ? 'Start time relative to sunrise is steady across this range.' : 'Lately the first bird comes ' + Math.round(Math.abs(c)) + ' min ' + (c < 0 ? 'earlier' : 'later') + ' relative to sunrise than at the start of this range.');
  }
  h += '<div class="dbh">What your data says</div>';
  for (i = 0; i < ins.length; i++) { h += '<div class="dbi">' + esc(ins[i]) + '</div>'; }
  return h;
}
/* ---- sensor charts ---- */
var dbSel = -1;   // point picked on the sensor chart (-1 = latest)
function sensHtml(j) {
  var p = j.pts, n = p.length, T = [], U = [], P = [], i, pts = 0, rt, rh, rp, lines, marks = [], sel = -1, q, tm, h, ev = j.hourly ? 3 : Math.max(1, Math.ceil(n / 8));
  for (i = 0; i < n; i++) { T.push(p[i].t); U.push(p[i].u); P.push(p[i].p); if (p[i].t !== null) { pts++; sel = i; } }
  if (pts < 2) { return '<div class="dbld">Not enough sensor readings in this range yet.</div>'; }
  rt = range(T); rh = range(U); rp = range(P);
  if (dbSel >= 0 && dbSel < n && T[dbSel] !== null) { sel = dbSel; }
  tm = (rt[0] + rt[1]) / 2;
  lines = [{ v: T, min: rt[0], max: rt[1], color: '#e5b062' }];
  if (rh) { lines.push({ v: U, min: rh[0], max: rh[1], color: '#7fc0d6' }); }
  if (rp) { lines.push({ v: P, min: rp[0], max: rp[1], color: '#d0524a', dash: 1 }); }
  for (i = 0; i < n; i++) { if (T[i] !== null) { marks.push({ i: i, v: T[i], min: rt[0], max: rt[1], sel: i === sel }); } }
  q = p[sel];
  h = '<div class="dbch">' + chart({ n: n, yl: [Math.round(rt[1]) + '°', Math.round(tm) + '°', Math.round(rt[0]) + '°'], every: ev, marks: marks, lines: lines,
    xl: function (k) { return j.hourly ? pad(k) + 'h' : dmy(p[k].l, 0); } }) + '</div>';
  h += '<div class="dbc"><b>' + (j.hourly ? q.l + ':00' : dmy(q.l, 0)) + '</b> · ' + q.t + '°C' + (!j.hourly && q.tn !== null ? ' (' + q.tn + '–' + q.tx + ')' : '') +
    (q.u !== null ? ' · humidity ' + q.u + ' %' : '') + (q.p !== null ? ' · PM2.5 ' + q.p : '') + ' · tap a dot for another ' + (j.hourly ? 'hour' : 'day') + '</div>';
  h += '<div class="dbc">amber = temperature · blue = humidity · dashed red = PM2.5 (each line has its own scale)' + (j.hourly ? '' : ' · daily averages') + '</div>';
  return h;
}
function tbandHtml(j) {
  var b = j.bands, v = [], i, best = null, mx, h;
  if (j.hours < 24 || !b.length) { return '<div class="dbld">Collecting data: needs about a day of sensor readings (' + j.hours + ' hours in this range).</div>'; }
  for (i = 0; i < b.length; i++) { v.push(b[i].avg); if (!best || b[i].avg > best.avg) { best = b[i]; } }
  mx = maxOf(v);
  h = '<div class="dbch">' + chart({ n: b.length, bars: v, max: mx, yl: [mx, Math.round(mx / 2), 0], every: b.length > 9 ? 2 : 1,
    xl: function (k) { return b[k].lo + '–' + (b[k].lo + 2) + '°'; } }) + '</div>';
  return h + RO + '<div class="dbc">Busiest band:<b>' + best.lo + '–' + (best.lo + 2) + '°C</b> (' + best.avg + ' detections per hour) · ' + j.hours + ' hours of sensor data · a band with few hours is less reliable</div>';
}
/* ---- birds against the air sensor ---- */
var AIRC = ['#4fa36a', '#9bc25a', '#e0c14f', '#e08a3c', '#d0524a', '#a0345a'];
var AIRS = ['Good', 'Satis.', 'Moderate', 'Poor', 'V. poor', 'Severe'];
var smallCache = {};
// Small-box versions load their data from the detail API (the server caches it for 60 s) and show the last answer while refreshing.
function asyncSmall(m, build) {
  var c = smallCache[m] ? build(smallCache[m]) : { n: 'loading…', h: '<div class="fact">Loading…</div>' };
  return { n: c.n, h: c.h, after: function () {
    var idx = chartIdx;
    getJson(API + '?action=detail&m=' + m + '&r=all', function (r) {
      if (!r || r.status !== 'success') { return; }
      smallCache[m] = r;
      if (chartIdx !== idx) { return; }
      var b = build(r);
      $('cnote').textContent = b.n;
      $('cbody').innerHTML = b.h;
    }, function () {});
  } };
}
function lowNote(j) {
  return j.ndays < 14 ? '<div class="dbc">Low data: ' + j.hours + ' hours over ' + j.ndays + ' day' + (j.ndays === 1 ? '' : 's') + ' of sensor log. Treat this as a hint, not a result.</div>' : '';
}
function bandChart(j) {
  var b = j.bands, v = [], ref = [], i, mx = 100, air = j.m === 'aband';
  for (i = 0; i < b.length; i++) { v.push(b[i].idx === null ? 0 : b[i].idx); ref.push(100); if (v[i] > mx) { mx = v[i]; } }
  mx = Math.ceil(mx / 50) * 50;
  return chart({ n: b.length, bars: v, max: mx, yl: [mx, Math.round(mx / 2), 0], every: 1,
    xl: function (k) { return air ? AIRS[b[k].k] : b[k].name; },
    col: function (k) { return b[k].n < 3 ? '#4a5a4d' : (air ? AIRC[b[k].k] : ''); },
    lines: [{ v: ref, min: 0, max: mx, color: '#f0d27a', dash: 1 }] });
}
function bandSmall(j) {
  if (j.hours < 6) { return { n: '', h: '<div class="fact">Collecting data: needs a few hours of sensor readings (' + j.hours + ' so far).</div>' }; }
  return { n: 'activity vs a normal hour (100) · ' + j.hours + ' hours of data', h: bandChart(j) };
}
function bandHtml(j) {
  var b = j.bands, i, t = '';
  if (j.hours < 6) { return '<div class="dbld">Collecting data: needs a few hours of sensor readings (' + j.hours + ' in this range).</div>'; }
  for (i = 0; i < b.length; i++) { if (b[i].n) { t += (t ? ' · ' : '') + b[i].name + ' ' + b[i].n + ' h'; } }
  return '<div class="dbch">' + bandChart(j) + '</div>' + RO +
    '<div class="dbc">Bars: how busy birds were compared with a normal hour of the same time of day (100 = normal, dashed line). Dim bar = under 3 hours of readings.</div>' +
    '<div class="dbc">Hours of readings: ' + t + '</div>' + lowNote(j);
}
function adayChart(j) {
  var d = j.days, p = [], c = [], i, mp = 50, mc = 10;
  for (i = 0; i < d.length; i++) { p.push(d[i].p === null ? 0 : d[i].p); c.push(d[i].c); if (p[i] > mp) { mp = p[i]; } if (c[i] > mc) { mc = c[i]; } }
  mp = Math.ceil(mp / 50) * 50;
  mc = Math.ceil(mc / 50) * 50;
  return chart({ n: d.length, bars: p, max: mp, yl: [mp, Math.round(mp / 2), 0], every: Math.max(1, Math.ceil(d.length / 8)),
    xl: function (k) { return dmy(d[k].d, 0); },
    col: function (k) { return d[k].p === null ? '#4a5a4d' : aqi(d[k].p)[2]; },
    lines: [{ v: c, min: 0, max: mc, color: '#f0d27a' }] });
}
function adaySmall(j) {
  if (j.ndays < 2) { return { n: '', h: '<div class="fact">Collecting data: needs at least two days of sensor readings (' + j.ndays + ' so far).</div>' }; }
  return { n: 'bars: PM2.5 (colour = air band) · line: detections per day', h: adayChart(j) };
}
function adayHtml(j) {
  if (j.ndays < 2) { return '<div class="dbld">Collecting data: needs at least two days of sensor readings (' + j.ndays + ' in this range).</div>'; }
  return '<div class="dbch">' + adayChart(j) + '</div>' + RO +
    '<div class="dbc">Bars: average PM2.5 each day, coloured by air band · yellow line: bird detections that day · days with under 6 hours of readings are less reliable</div>' + lowNote(j);
}
function acmpChart(j) {
  var a = j.clean.v, b = j.smoky.v, mx = Math.max(maxOf(a), maxOf(b));
  return chart({ n: 24, bars: a, max: mx, yl: [mx, Math.round(mx / 2), 0], every: 3, xl: function (k) { return pad(k) + 'h'; },
    col: function () { return '#4fa36a'; }, lines: [{ v: b, min: 0, max: mx, color: '#d0524a' }] });
}
function acmpSmall(j) {
  if (!j.clean) { return { n: '', h: '<div class="fact">Collecting data: needs two days with at least 6 hours of sensor readings each.</div>' }; }
  return { n: 'green bars: ' + dmy(j.clean.d, 0) + ' (PM2.5 ' + j.clean.p + ') · red line: ' + dmy(j.smoky.d, 0) + ' (PM2.5 ' + j.smoky.p + ')', h: acmpChart(j) };
}
function acmpHtml(j) {
  var a, b, i, ta = 0, tb = 0;
  if (!j.clean) { return '<div class="dbld">Needs two days with at least 6 hours of sensor readings each (found ' + j.ndays + ' day' + (j.ndays === 1 ? '' : 's') + ' of readings in this range).</div>'; }
  a = j.clean; b = j.smoky;
  for (i = 0; i < 24; i++) { ta += a.v[i]; tb += b.v[i]; }
  return '<div class="dbch">' + acmpChart(j) + '</div>' + RO +
    '<div class="dbc"><b>Cleanest day</b> (green bars): ' + dmy(a.d, 0) + ' · PM2.5 ' + a.p + ' (' + aqi(a.p)[1] + ') · ' + fmt(ta) + ' detections</div>' +
    '<div class="dbc"><b>Smokiest day</b> (red line): ' + dmy(b.d, 0) + ' · PM2.5 ' + b.p + ' (' + aqi(b.p)[1] + ') · ' + fmt(tb) + ' detections</div>' + lowNote(j);
}
var dbLife = 'most';   // sort order on the All birds heard list
function aspHtml(j) {
  var t = '', i, w;
  if (!j.list.length) { return '<div class="dbld">Not enough readings yet: a bird needs 3 hours of readings in cleaner air and 3 in poor air (PM2.5 above 90), 10 detections, and a normal level of at least 20 in cleaner air. So far: ' + j.hc + ' cleaner hours, ' + j.hq + ' poor hours.</div>'; }
  for (i = 0; i < j.list.length; i++) {
    w = j.list[i];
    t += '<div class="dwr"><b class="' + (w.ch >= 0 ? 'up' : 'dn') + '">' + (w.ch > 0 ? '+' : '') + w.ch + '%</b><span>' + esc(w.name) + '</span><em>cleaner air ' + w.ic + ' · poor air ' + w.ip + ' · at least ' + w.nh + ' h each</em></div>';
  }
  return t + '<div class="dbc">Activity in poor air (PM2.5 above 90) against cleaner air, hour of day by hour of day. Index 100 = a normal hour for that bird. Hours of readings: ' + j.hc + ' cleaner · ' + j.hq + ' poor</div>' + lowNote(j);
}
function aspSmall(j) {
  var l = j.list, p = l.length <= 5 ? l : l.slice(0, 3).concat(l.slice(-2)), t = '', i, w;
  if (!l.length) { return { n: '', h: '<div class="fact">Collecting data: a bird needs 3 hours of readings in cleaner and in poor air (so far ' + j.hc + ' and ' + j.hq + ' hours).</div>' }; }
  for (i = 0; i < p.length; i++) {
    w = p[i];
    t += '<div class="dwr"><b class="' + (w.ch >= 0 ? 'up' : 'dn') + '">' + (w.ch > 0 ? '+' : '') + w.ch + '%</b><span>' + esc(w.name) + '</span><em>in poor air vs cleaner</em></div>';
  }
  return { n: 'activity in poor air (PM2.5 above 90) · ' + j.hours + ' hours of data', h: t };
}
function lifeHtml(j) {
  var a = j.list.slice(), i, w, h, srt = [['most', 'Most heard'], ['new', 'Newest first'], ['old', 'Oldest first'], ['az', 'A–Z']];
  if (!a.length) { return '<div class="dbld">No birds in this range.</div>'; }
  a.sort(function (x, y) {
    if (dbLife === 'az') { return x.name < y.name ? -1 : (x.name > y.name ? 1 : 0); }
    if (dbLife === 'new') { return x.f < y.f ? 1 : (x.f > y.f ? -1 : y.tot - x.tot); }
    if (dbLife === 'old') { return x.f < y.f ? -1 : (x.f > y.f ? 1 : y.tot - x.tot); }
    return y.c - x.c;
  });
  h = '<div class="dbr">';
  for (i = 0; i < srt.length; i++) { h += '<button class="dbq' + (srt[i][0] === dbLife ? ' on' : '') + '" data-q="' + srt[i][0] + '">' + srt[i][1] + '</button>'; }
  h += '<i></i></div><div class="dbc"><b>' + a.length + ' species</b> in this range · ' + j.all + ' heard ever · tap a bird to open it</div><div id="dblife">';
  for (i = 0; i < a.length; i++) {
    w = a[i];
    h += '<div class="dwr lfr" data-s="' + esc(w.sci) + '" data-n="' + esc(w.name) + '"><b>' + fmt(w.c) + '</b><span>' + esc(w.name) + '</span><em>first ' + dmy(w.f, 1) + ' · last ' + dmy(w.l, 1) + '</em></div>';
  }
  return h + '</div>';
}
function lifeSmall(j) {
  var a = j.list.slice(0, 400), t = '', i, w;
  a.sort(function (x, y) { return x.f < y.f ? 1 : (x.f > y.f ? -1 : y.tot - x.tot); });
  for (i = 0; i < Math.min(5, a.length); i++) {
    w = a[i];
    t += '<div class="dwr"><b>' + dmy(w.f, 0) + '</b><span>' + esc(w.name) + '</span><em>' + fmt(w.tot) + ' detections</em></div>';
  }
  return { n: j.all + ' species heard so far · newest additions · tap to open the full list', h: t };
}
function seenRows(l, n, kind) {
  var t = '', i, w;
  for (i = 0; i < l.length && i < n; i++) {
    w = l[i];
    t += '<div class="dwr' + (kind ? ' lfr' : '') + '"' + (kind ? ' data-s="' + esc(w.sci) + '" data-n="' + esc(w.name) + '"' : '') + '><b>' + (w.ago === 0 ? 'today' : w.ago + ' d') + '</b><span>' + esc(w.name) + '</span><em>heard on ' + w.dd + ' day' + (w.dd === 1 ? '' : 's') + ' · last ' + dmy(w.l, 1) + '</em></div>';
  }
  return t;
}
function seenList(j) { var l = j.list.filter(function (w) { return w.ago >= 1; }); l.sort(function (x, y) { return y.ago - x.ago || y.dd - x.dd; }); return l; }
function seenSmall(j) { return { n: 'not heard for the longest · heard on at least 2 days', h: seenRows(seenList(j).filter(function (w) { return w.dd >= 2; }), 5, 0) }; }
function seenHtml(j) {
  var l = seenList(j);
  if (!l.length) { return '<div class="dbld">Every bird was heard today.</div>'; }
  return '<div class="dbc"><b>' + l.length + ' species</b> not heard today · longest quiet first · tap a bird to open it</div><div id="dblife">' + seenRows(l, 400, 1) + '</div>';
}
function moonChart(j) {
  var b = j.bands, v = [], i, mx;
  for (i = 0; i < b.length; i++) { v.push(b[i].avg === null ? 0 : b[i].avg); }
  mx = Math.max(5, Math.ceil(maxOf(v)));
  return chart({ n: b.length, bars: v, max: mx, yl: [mx, Math.round(mx / 2), 0], every: 1, xl: function (k) { return b[k].name; },
    col: function (k) { return b[k].nights < 3 ? '#4a5a4d' : ''; } });
}
function moonSmall(j) {
  if (j.nights < 5) { return { n: '', h: '<div class="fact">Collecting data: needs a few nights of detections (' + j.nights + ' so far).</div>' }; }
  return { n: 'average night calls per night, by moon phase · ' + j.nights + ' nights', h: moonChart(j) };
}
function moonHtml(j) {
  var b = j.bands, t = '', i;
  if (j.nights < 3) { return '<div class="dbld">Collecting data: needs a few nights (' + j.nights + ' in this range).</div>'; }
  for (i = 0; i < b.length; i++) { t += (t ? ' · ' : '') + b[i].name + ' ' + b[i].nights; }
  return '<div class="dbch">' + moonChart(j) + '</div>' + RO +
    '<div class="dbc">Bars: average night detections per night. Dim bar = under 3 nights.</div><div class="dbc">Nights counted: ' + t + '</div>' +
    (j.nights < 30 ? '<div class="dbc">Low data: ' + j.nights + ' nights. A moon cycle is 29 days, so give it a few months.</div>' : '');
}
function relLab(k) { var o = k * 30 - 120; return o === 0 ? 'rise' : (o > 0 ? '+' : '−') + Math.abs(o / 60) + 'h'; }
function relChart(j, ov) {
  var mx = maxOf(j.v), o;
  if (ov) { mx = Math.max(mx, maxOf(j.prev)); }
  o = { n: 28, bars: j.v, max: mx, yl: [fmt(mx), fmt(Math.round(mx / 2)), 0], every: 2, xl: relLab, hl: 4 };
  if (ov) { o.lines = [{ v: j.prev, min: 0, max: mx, color: '#e5b062', dash: 1 }]; }
  return chart(o);
}
function relSmall(j) { return { n: 'detections by time from sunrise · ' + j.ndays + ' days', h: relChart(j, false) }; }
function dbChartHtml(cfg, j) {
  var m = cfg.m, v = j.v || [], n = v.length, ov = dbCmp && cfg.ov !== false && j.prev, mx, o, w, k, t, rows = [], lab, mo;
  if (m === 'dawn') { return dawnHtml(j); }
  if (m === 'aspecies') { return aspHtml(j); }
  if (m === 'moon') { return moonHtml(j); }
  if (m === 'seen') { return seenHtml(j); }
  if (m === 'rel') { return j.total ? '<div class="dbch">' + relChart(j, ov) + '</div>' + RO + '<div class="dbc">The bar labelled rise is the half hour starting at sunrise. Each day is lined up on its own sunrise.</div>' : '<div class="dbld">No detections in this range.</div>'; }
  if (m === 'life') { return lifeHtml(j); }
  if (m === 'rare' || m === 'reg') {
    if (!j.list.length) { return '<div class="dbld">No birds in this range.</div>'; }
    t = '';
    for (k = 0; k < j.list.length; k++) {
      w = j.list[k];
      t += m === 'rare' ? '<div class="dwr"><b>' + fmt(w.tot) + '×</b><span>' + esc(w.name) + '</span><em>' + fmt(w.c) + ' in this range</em></div>' :
        '<div class="dwr"><b>' + w.dd + '/' + j.span + '</b><span>' + esc(w.name) + '</span><em>' + fmt(w.c) + ' detections</em></div>';
    }
    return t + '<div class="dbc">' + (m === 'rare' ? 'left number = detections ever (all time)' : 'left number = days heard out of ' + j.span) + '</div>';
  }
  if (m === 'top') { return j.list.length ? hbars(j.list) : '<div class="dbld">No detections in this range.</div>'; }
  if (m === 'dark') {
    if (!j.list.length) { return '<div class="dbld">No night detections in this range.</div>'; }
    for (k = 0; k < j.list.length; k++) { rows.push({ name: j.list[k].name + ' · ' + j.list[k].nights + ' night' + (j.list[k].nights === 1 ? '' : 's'), c: j.list[k].c }); }
    return hbars(rows) + '<div class="dbc">' + fmt(j.total) + ' night detections on ' + j.nights + ' nights</div>';
  }
  if (m === 'ncal') {
    if (!j.grid.length) { return '<div class="dbld">No night detections in this range.</div>'; }
    t = Math.max(1, Math.ceil(j.days.length / 8));
    return heat(j.grid.map(function (r) { return { lab: r.name, v: r.v }; }), { lw: 170, xl: function (q) { return q % t === 0 ? dmy(j.days[q], 0) : ''; } }) + RO.replace('bar', 'square');
  }
  if (m === 'sens') { return sensHtml(j); }
  if (m === 'tband') { return tbandHtml(j); }
  if (m === 'aband' || m === 'hband') { return bandHtml(j); }
  if (m === 'aday') { return adayHtml(j); }
  if (m === 'acmp') { return acmpHtml(j); }
  if (m === 'heat') {
    for (w = 0; w < 7; w++) { rows.push({ w: w, v: j.grid[w] }); }
    return heat(rows) + RO.replace('bar', 'square');
  }
  mx = maxOf(v);
  if (ov) { mx = Math.max(mx, maxOf(j.prev)); }
  if (m === 'typical') { mx = Math.ceil(Math.max(mx, maxOf(D.hourly))); }
  o = { n: n, bars: v, max: mx, yl: [fmt(mx), fmt(Math.round(mx / 2)), 0], every: 1 };
  if (ov) { o.lines = [{ v: j.prev, min: 0, max: mx, color: '#e5b062', dash: 1 }]; }
  if (m === 'hour' || m === 'typical') {
    o.xl = function (q) { return pad(q) + 'h'; };
    o.every = 3;
    if (m === 'hour' && j.r === 'today') { o.hl = parseInt(D.now.slice(11, 13), 10); }
    if (m === 'typical') {
      t = [];
      k = parseInt(D.now.slice(11, 13), 10);
      for (w = 0; w < 24; w++) { t.push(w <= k ? D.hourly[w] : null); }
      o.lines = [{ v: t, min: 0, max: mx, color: '#f0d27a' }];
    }
  } else if (m === 'weekday') {
    o.xl = function (q) { return WDN[q]; };
  } else if (m === 'conf') {
    o.xl = function (q) { return (65 + q * 5) + (q === 6 ? '%+' : '%'); };
    o.col = function (q) { var f = q / 6; return 'rgb(' + Math.round(229 - 150 * f) + ',' + Math.round(176 - 13 * f) + ',' + Math.round(98 + 8 * f) + ')'; };
  } else {   // day, spday, month, disc: dated buckets
    lab = j.labels || [];
    mo = lab.length && lab[0].length === 7;
    o.xl = function (q) {
      var s = lab[q] || '';
      return mo ? MON[parseInt(s.slice(5, 7), 10) - 1] + ' ’' + s.slice(2, 4) : parseInt(s.slice(8), 10) + ' ' + MON[parseInt(s.slice(5, 7), 10) - 1];
    };
    o.every = Math.max(1, Math.ceil(n / 8));
  }
  return chart(o) + RO;
}
// Tap a bar (or heatmap square) to read its exact value.
var RO = '<div class="dbc" id="dbro">Tap a bar for its exact value.</div>';
function dbVal(cfg, j, k) {
  var m = cfg.m, v = j.v ? j.v[k] : 0, u = cfg.unit || 'detections', a, lab, nm, s, pv = (dbCmp && cfg.ov !== false && j.prev) ? j.prev[k] : undefined;
  if (m === 'dawn') {
    a = k * 15 - 90;
    return '<b>' + (a >= 0 ? a + '–' + (a + 15) + ' min after sunrise' : Math.abs(a + 15) + '–' + Math.abs(a) + ' min before sunrise') + '</b> · ' + fmt(j.bins[k]) + ' detections';
  }
  if (m === 'moon') { a = j.bands[k]; return '<b>' + a.name + '</b> · ' + (a.nights ? a.avg + ' calls per night on average · ' + a.nights + ' night' + (a.nights === 1 ? '' : 's') : 'no nights in this range'); }
  if (m === 'rel') { a = k * 30 - 120; return '<b>' + (a >= 0 ? a + '–' + (a + 30) + ' min after sunrise' : Math.abs(a + 30) + '–' + Math.abs(a) + ' min before sunrise') + '</b> · ' + fmt(v) + ' detections' + (pv !== undefined && pv !== null ? ' · period before: ' + fmt(pv) : ''); }
  if (m === 'tband') { a = j.bands[k]; return '<b>' + a.lo + '–' + (a.lo + 2) + '°C</b> · ' + a.avg + ' detections per hour · ' + a.n + ' hour' + (a.n === 1 ? '' : 's') + ' of readings'; }
  if (m === 'aband' || m === 'hband') {
    a = j.bands[k];
    return '<b>' + esc(a.name) + '</b> · ' + (a.n ? (a.idx === null ? 'no usual level yet for these hours' : 'activity index ' + a.idx + ' (100 = normal)') + ' · ' + a.avg + ' detections per hour · ' + a.n + ' hour' + (a.n === 1 ? '' : 's') + ' of readings' : 'no readings in this band yet');
  }
  if (m === 'aday') { a = j.days[k]; return '<b>' + dayName(a.d) + '</b> · ' + (a.p === null ? 'no air readings' : 'PM2.5 ' + a.p + ' (' + aqi(a.p)[1] + ') · ' + a.h + ' hours of readings') + ' · ' + fmt(a.c) + ' detections'; }
  if (m === 'acmp') { return '<b>' + pad(k) + ':00</b> · cleanest day ' + j.clean.v[k] + ' · smokiest day ' + j.smoky.v[k] + ' detections'; }
  if (m === 'hour') { s = '<b>' + pad(k) + ':00–' + pad(k) + ':59</b> · ' + fmt(v) + ' ' + u; }
  else if (m === 'typical') { s = '<b>' + pad(k) + ':00</b> · average ' + v + ' per hour' + (k <= parseInt(D.now.slice(11, 13), 10) ? ' · today ' + D.hourly[k] : ''); }
  else if (m === 'weekday') { s = '<b>' + WDN[k] + '</b> · average ' + fmt(v) + ' per day'; }
  else if (m === 'conf') { s = '<b>' + (65 + k * 5) + (k === 6 ? '% and above' : '–' + (70 + k * 5) + '%') + '</b> · ' + fmt(v) + ' ' + u; }
  else {
    lab = (j.labels || [])[k] || '';
    nm = lab.length === 7 ? MON[parseInt(lab.slice(5, 7), 10) - 1] + ' ' + lab.slice(0, 4) : dayName(lab);
    s = '<b>' + nm + '</b> · ' + fmt(v) + ' ' + u + (m === 'disc' ? ' heard so far' : '');
  }
  return pv !== undefined && pv !== null ? s + ' · period before: ' + fmt(pv) : s;
}
function dbTap(cfg) {
  var j = dbData, ro = $('dbro'), m = cfg.m, i, r, nodes, last = null, cs, rws;
  function mark(el, cls) { if (last) { last.style.background = ''; last.style.outline = ''; } last = el; if (cls) { el.style.outline = '2px solid #f0d27a'; } else { el.style.background = 'rgba(240,210,122,.16)'; } }
  if (m === 'heat' || m === 'ncal') {
    rws = $('dbbody').querySelectorAll('.hmr');
    for (r = 0; r < rws.length; r++) {
      cs = rws[r].querySelectorAll('i');
      for (i = 0; i < cs.length; i++) {
        cs[i].onclick = (function (rr, ii) { return function () {
          var v = m === 'heat' ? j.grid[rr][ii] : j.grid[rr].v[ii];
          ro.innerHTML = m === 'heat' ? '<b>' + WDN[rr] + ' ' + pad(ii) + ':00</b> · ' + fmt(v) + ' detections in this range' :
            '<b>' + esc(j.grid[rr].name) + '</b> · night of ' + dmy(j.days[ii], 0) + ' · ' + v + ' call' + (v === 1 ? '' : 's');
          mark(this, 1);
        }; })(r, i);
      }
    }
    return;
  }
  nodes = $('dbbody').querySelectorAll(m === 'dawn' ? '.dbs2 .b' : '.dbch .b');
  for (i = 0; i < nodes.length; i++) {
    nodes[i].onclick = (function (ii) { return function () { ro.innerHTML = dbVal(cfg, j, ii); mark(this, 0); }; })(i);
  }
}
function dbCmpHtml(cfg, j) {
  if (j.prevTotal === undefined) { return ''; }
  var a = j.total, b = j.prevTotal, p, nm = j.r === 'today' ? ['Today so far', 'yesterday (whole day)'] : ['This period', 'the period before'];
  var h = '<div class="dbc">' + nm[0] + ': <b>' + fmt(a) + '</b> ' + (cfg.unit || 'detections') + ' · ' + nm[1] + ': <b>' + fmt(b) + '</b>';
  if (b > 0) { p = Math.round((a - b) / b * 100); h += ' · <b class="' + (p >= 0 ? 'up' : 'dn') + '">' + (p > 0 ? '+' : '') + p + '%</b>'; } else { h += ' · no earlier data'; }
  if (dbCmp && cfg.ov !== false && j.prev) { h += ' · dashed line = ' + nm[1]; }
  return h + '</div>';
}
function dbWire(cfg) {
  var b = $('dbbody').querySelectorAll('.dbb'), i, mk = $('dbbody').querySelectorAll('.mk');
  if ($('dbro') && dbData) { dbTap(cfg); }
  for (i = 0; i < mk.length; i++) {
    mk[i].onclick = function () {
      var ix = parseInt(this.getAttribute('data-i'), 10);
      if (dbData && dbData.days) { dbDayLoad(dbData.days[ix].d); } else if (dbData && dbData.pts) { dbSel = ix; renderDb(); }
    };
  }
  var lq = $('dbbody').querySelectorAll('.dbq'), lr = $('dbbody').querySelectorAll('.lfr');
  for (i = 0; i < lq.length; i++) { lq[i].onclick = function () { dbLife = this.getAttribute('data-q'); renderDb(); }; }
  for (i = 0; i < lr.length; i++) {
    lr[i].onclick = function () { openViewer({ sci: this.getAttribute('data-s'), name: this.getAttribute('data-n'), tags: '', rec: null, stats: '' }); };
  }
  var pk = $('dbbody').querySelectorAll('.dbp');
  for (i = 0; i < pk.length; i++) {
    pk[i].onclick = function () {
      if (!this.hasAttribute('data-s')) { return; }
      dbSci = this.getAttribute('data-s'); dbSciName = this.getAttribute('data-n') || ''; dbPickOpen = false;
      dbData = null; dbFail = false; dbSel = -1;
      renderDb();
      dbLoad();
    };
  }
  for (i = 0; i < b.length; i++) {
    b[i].onclick = function () {
      if (this.id === 'dbcmp') { dbCmp = !dbCmp; renderDb(); return; }
      if (this.id === 'dbbird') { dbPickOpen = !dbPickOpen; dbSpeciesLoad(); renderDb(); return; }
      var r = this.getAttribute('data-r');
      if (cfg.r.indexOf(r) < 0 || r === dbRange) { return; }
      dbRange = r; dbData = null; dbFail = false; dbSel = -1;
      renderDb();
      dbLoad();
    };
  }
}
function dbLoad() {
  var cfg = dbCfg(), req;
  if (!cfg) { return; }
  req = ++dbReq;
  getJson(API + '?action=' + (cfg.m === 'dawn' ? 'dawn' : 'detail&m=' + cfg.m) + '&r=' + dbRange + (cfg.sp && dbSci ? '&sci=' + encodeURIComponent(dbSci) : ''), function (j) {
    if (req !== dbReq || !dbOn) { return; }
    dbFail = j.status !== 'success';
    dbData = dbFail ? null : j;
    if (dbData && cfg.m === 'dawn') { dawnPick(dbData); }
    renderDb();
  }, function () { if (req === dbReq && dbOn) { dbFail = true; renderDb(); } });
}
// Plain sentences built from the numbers the window just loaded.
function dbBucket(lab) { return lab.length === 7 ? MON[parseInt(lab.slice(5, 7), 10) - 1] + ' ' + lab.slice(0, 4) : dayName(lab); }
function dbInsights(cfg, j) {
  var m = cfg.m, ins = [], v = j.v || [], i, s = 0, pk = 0, lo = 0, a, b, c, z = 0, lab = j.labels || [], per, l;
  function pct(x, y) { return y > 0 ? Math.round(x / y * 100) : 0; }
  for (i = 0; i < v.length; i++) { s += v[i]; if (v[i] > v[pk]) { pk = i; } if (v[i] < v[lo]) { lo = i; } if (!v[i]) { z++; } }
  per = lab.length && lab[0].length === 7 ? 'month' : 'day';
  if (m === 'hour' && s) {
    ins.push('Busiest hour: ' + pad(pk) + ':00–' + pad(pk) + ':59 with ' + fmt(v[pk]) + ' detections (' + pct(v[pk], s) + '% of the total).');
    for (a = 0, i = 5; i < 10; i++) { a += v[i]; }
    ins.push(pct(a, s) + '% of detections happen between 05:00 and 09:59.');
    for (a = 0, i = 21; i < 24; i++) { a += v[i]; }
    for (i = 0; i < 5; i++) { a += v[i]; }
    if (a) { ins.push(pct(a, s) + '% are heard at night (21:00–04:59).'); }
  } else if (m === 'day' && s) {
    ins.push('Busiest ' + per + ': ' + dbBucket(lab[pk]) + ' with ' + fmt(v[pk]) + ' detections.');
    ins.push('Average: ' + fmt(Math.round(s / v.length)) + ' detections per ' + per + '.');
    if (z) { ins.push('Nothing was detected on ' + z + ' ' + per + (z === 1 ? '' : 's') + ' (the recorder may have been off).'); } else { ins.push('Quietest ' + per + ': ' + dbBucket(lab[lo]) + ' with ' + fmt(v[lo]) + '.'); }
  } else if (m === 'spday' && s) {
    ins.push('Most species in one ' + per + ': ' + v[pk] + ' on ' + dbBucket(lab[pk]) + '.');
    ins.push('Average: ' + (s / v.length).toFixed(1) + ' different species per ' + per + '.');
  } else if (m === 'month' && s) {
    ins.push('Richest month: ' + dbBucket(lab[pk]) + ' with ' + v[pk] + ' species.');
    if (v.length > 1 && lab[lo] !== D.now.slice(0, 7)) { ins.push('Quietest month: ' + dbBucket(lab[lo]) + ' with ' + v[lo] + ' species.'); }
  } else if (m === 'weekday' && s) {
    ins.push('Busiest weekday: ' + WDN[pk] + ' (average ' + fmt(v[pk]) + ' detections).');
    ins.push('Quietest weekday: ' + WDN[lo] + ' (average ' + fmt(v[lo]) + ').');
  } else if (m === 'conf' && s) {
    ins.push(pct(v[5] + v[6], s) + '% of detections are 90% confident or higher.');
    if (pct(v[0], s) > 0) { ins.push(pct(v[0], s) + '% sit in the lowest band (65–70%). Treat those with care: some may be wrong.'); }
  } else if (m === 'heat') {
    a = 0; b = 0; c = 0;
    for (i = 0; i < 7; i++) { for (l = 0; l < 24; l++) { if (j.grid[i][l] > a) { a = j.grid[i][l]; b = i; c = l; } } }
    if (a) { ins.push('Busiest slot: ' + WDN[b] + ' at ' + pad(c) + ':00 with ' + fmt(a) + ' detections.'); }
  } else if (m === 'typical' && s) {
    c = parseInt(D.now.slice(11, 13), 10);
    for (a = 0, b = 0, i = 0; i <= c; i++) { a += D.hourly[i]; b += v[i]; }
    if (b > 0) { ins.push('So far today: ' + fmt(a) + ' detections, ' + Math.abs(Math.round((a - b) / b * 100)) + '% ' + (a >= b ? 'above' : 'below') + ' a typical day by this hour.'); }
    ins.push('A typical day peaks at ' + pad(pk) + ':00 (about ' + v[pk] + ' detections an hour).');
  } else if (m === 'disc' && v.length) {
    ins.push(v[v.length - 1] + ' species heard so far.');
    if (v.length > 3) { ins.push((v[v.length - 1] - v[v.length - 4]) + ' of them are new in the last 3 months.'); }
  } else if (m === 'top' && j.list.length) {
    ins.push(j.list[0].name + ' leads with ' + fmt(j.list[0].c) + ' detections (' + pct(j.list[0].c, j.total) + '% of everything heard).');
    for (a = 0, i = 0; i < Math.min(3, j.list.length); i++) { a += j.list[i].c; }
    ins.push('The top 3 birds make up ' + pct(a, j.total) + '% of all detections in this range.');
  } else if (m === 'dark' && j.list.length) {
    ins.push(j.list[0].name + ' is the most frequent night caller: ' + fmt(j.list[0].c) + ' detections on ' + j.list[0].nights + ' night' + (j.list[0].nights === 1 ? '' : 's') + '.');
    ins.push(fmt(j.total) + ' night detections across ' + j.nights + ' night' + (j.nights === 1 ? '' : 's') + ' in this range.');
  } else if (m === 'ncal' && j.grid.length) {
    for (a = 0, i = 0; i < j.grid[0].v.length; i++) { if (j.grid[0].v[i]) { a++; } }
    ins.push(j.grid[0].name + ' called on ' + a + ' of ' + j.days.length + ' nights.');
  } else if (m === 'sens') {
    a = null; b = null; c = null;
    for (i = 0; i < j.pts.length; i++) {
      l = j.pts[i];
      if (l.t === null) { continue; }
      if (!a || l.t < a.t) { a = l; }
      if (!b || l.t > b.t) { b = l; }
      if (l.p !== null && (!c || l.p > c.p)) { c = l; }
    }
    if (a) { ins.push('Temperature ranged from ' + a.t + '°C (' + (j.hourly ? a.l + ':00' : dmy(a.l, 0)) + ') to ' + b.t + '°C (' + (j.hourly ? b.l + ':00' : dmy(b.l, 0)) + ').'); }
    if (c) { ins.push('Dust (PM2.5) peaked at ' + c.p + ' around ' + (j.hourly ? c.l + ':00' : dmy(c.l, 0)) + '. Lower is cleaner air.'); }
  } else if (m === 'tband' && j.bands.length) {
    a = null; b = null;
    for (i = 0; i < j.bands.length; i++) {
      if (j.bands[i].n < 3) { continue; }
      if (!a || j.bands[i].avg > a.avg) { a = j.bands[i]; }
      if (!b || j.bands[i].avg < b.avg) { b = j.bands[i]; }
    }
    if (a && b && a !== b && b.avg > 0) { ins.push('Birds were ' + (a.avg / b.avg).toFixed(1) + '× more active at ' + a.lo + '–' + (a.lo + 2) + '°C than at ' + b.lo + '–' + (b.lo + 2) + '°C (bands with at least 3 hours of readings).'); }
    ins.push('Temperature and time of day are linked, so warm bands can simply be the busy morning hours.');
  } else if (m === 'rare' && j.list.length) {
    for (a = 0, i = 0; i < j.list.length; i++) { if (j.list[i].tot === 1) { a++; } }
    ins.push('Rarest: ' + j.list[0].name + ', heard ' + fmt(j.list[0].tot) + ' time' + (j.list[0].tot === 1 ? '' : 's') + ' ever.');
    if (a) { ins.push(a + ' of these birds have been heard only once, ever.'); }
  } else if (m === 'reg' && j.list.length) {
    for (a = 0, i = 0; i < j.list.length; i++) { if (j.list[i].dd >= j.span) { a++; } }
    ins.push(a + ' bird' + (a === 1 ? ' was' : 's were') + ' heard on every one of the ' + j.span + ' days.');
  } else if ((m === 'aband' || m === 'hband') && j.hours >= 6) {
    a = null; b = 0; c = 0; z = 0; l = 0;
    for (i = 0; i < j.bands.length; i++) {
      if (j.bands[i].idx === null || j.bands[i].n < 3) { continue; }
      if (!a || j.bands[i].idx > a.idx) { a = j.bands[i]; }
      if (m === 'aband') { if (j.bands[i].k <= 2) { b += j.bands[i].idx * j.bands[i].n; c += j.bands[i].n; } else { z += j.bands[i].idx * j.bands[i].n; l += j.bands[i].n; } }
    }
    if (a) { ins.push('Birds were busiest (index ' + a.idx + ', where 100 is normal) when ' + (m === 'aband' ? 'the air was ' + a.name : 'humidity was ' + a.name) + '.'); }
    if (m === 'aband' && c >= 5 && l >= 5) { b = b / c; z = z / l; ins.push('In Poor or worse air, birds were ' + Math.abs(Math.round((z - b) / b * 100)) + '% ' + (z >= b ? 'more' : 'less') + ' active than in cleaner air, hour for hour.'); }
    else if (m === 'aband') { ins.push('Not enough hours in both clean and polluted air yet to compare them.'); }
    ins.push('A link is not a cause: weather and season change both the air and the birds.');
  } else if (m === 'aday' && j.ndays >= 2) {
    for (i = 0; i < j.days.length; i++) {
      if (j.days[i].p === null) { continue; }
      if (!a || j.days[i].p > a.p) { a = j.days[i]; }
      if (!b || j.days[i].p < b.p) { b = j.days[i]; }
    }
    if (a && b && a !== b) {
      ins.push('Smokiest day: ' + dayName(a.d) + ' (PM2.5 ' + a.p + ', ' + aqi(a.p)[1] + ') with ' + fmt(a.c) + ' detections.');
      ins.push('Cleanest day: ' + dayName(b.d) + ' (PM2.5 ' + b.p + ', ' + aqi(b.p)[1] + ') with ' + fmt(b.c) + ' detections.');
    }
  } else if (m === 'acmp' && j.clean) {
    for (a = 0, b = 0, i = 0; i < 24; i++) { a += j.clean.v[i]; b += j.smoky.v[i]; }
    if (a > 0) { ins.push('On the smokiest day birds made ' + fmt(b) + ' detections against ' + fmt(a) + ' on the cleanest day: ' + Math.abs(Math.round((b - a) / a * 100)) + '% ' + (b >= a ? 'more' : 'fewer') + '.'); }
    ins.push('Two days are a small sample; weather alone can explain a difference.');
  } else if (m === 'seen') {
    l = seenList(j).filter(function (w) { return w.dd >= 5; });
    if (l.length) { ins.push('Longest gone quiet (heard on 5+ days): ' + l[0].name + ', last heard ' + l[0].ago + ' days ago.'); }
    for (i = 0; i < j.list.length; i++) { if (j.list[i].ago <= 7) { z++; } }
    ins.push(z + ' of ' + j.list.length + ' species were heard in the last 7 days.');
    ins.push('Quiet for weeks can mean the bird has left for the season, not that the recorder missed it.');
  } else if (m === 'moon') {
    c = [];
    for (i = 0; i < j.bands.length; i++) { if (j.bands[i].nights >= 3) { c.push(j.bands[i]); } }
    if (c.length < 2) { ins.push('Not enough nights in each phase yet to compare (a phase needs 3 nights).'); }
    else {
      c.sort(function (x, y) { return y.avg - x.avg; });
      ins.push('Busiest on ' + c[0].name.toLowerCase() + ' nights: ' + c[0].avg + ' calls a night, against ' + c[c.length - 1].avg + ' on ' + c[c.length - 1].name.toLowerCase() + ' nights.');
      if (j.bands[0].nights >= 3 && j.bands[4].nights >= 3 && j.bands[0].avg > 0) { ins.push('Full-moon nights averaged ' + j.bands[4].avg + ' calls and new-moon nights ' + j.bands[0].avg + '.'); }
    }
    ins.push('A difference between phases is a hint only: weather, season and migration change night calls too.');
  } else if (m === 'rel' && s) {
    for (a = 0, i = 4; i < 8; i++) { a += v[i]; }
    for (b = 0, i = 0; i < 4; i++) { b += v[i]; }
    ins.push('Busiest half hour: ' + (pk * 30 - 120 >= 0 ? (pk * 30 - 120) + '–' + (pk * 30 - 90) + ' min after sunrise' : Math.abs(pk * 30 - 90) + '–' + Math.abs(pk * 30 - 120) + ' min before sunrise') + ' (' + fmt(v[pk]) + ' detections, ' + pct(v[pk], s) + '%).');
    ins.push(pct(a, s) + '% of detections fall in the first 2 hours after sunrise.');
    if (b) { ins.push(pct(b, s) + '% are heard before sunrise.'); }
    if (j.prevTotal) { ins.push('Total in this window: ' + fmt(s) + ' against ' + fmt(j.prevTotal) + ' in the period before.'); }
  } else if (m === 'aspecies') {
    if (!j.list.length) { ins.push('Not enough hours yet to compare any bird: it needs 3 hours of readings in cleaner air and 3 in poor air.'); }
    else {
      a = j.list[0]; b = j.list[j.list.length - 1];
      ins.push(a.name + ' was the most active in poor air: ' + (a.ch > 0 ? '+' : '') + a.ch + '% against cleaner air, hour for hour.');
      if (j.list.length > 1 && b.ch < 0) { ins.push(b.name + ' was the most affected: ' + b.ch + '% in poor air.'); }
      ins.push('Poor air means PM2.5 above 90. A link is not a cause: many birds sing when the air is still, which is also when smog builds up.');
    }
  } else if (m === 'life' && j.list.length) {
    a = j.list[0];
    for (i = 0; i < j.list.length; i++) { if (j.list[i].f > a.f) { a = j.list[i]; } if (j.list[i].tot === 1) { z++; } }
    ins.push(j.list.length + ' species heard in this range, out of ' + j.all + ' heard ever.');
    ins.push('Newest bird on the list: ' + a.name + ', first heard ' + dayName(a.f) + '.');
    if (z) { ins.push(z + ' species have been heard only once, ever.'); }
  }
  return ins;
}
function dbPanel(cfg) {
  var h = dbRangeRow(cfg), ins, i, t = '';
  if (dbData && dbData.m === cfg.m && dbData.r === dbRange) {
    $('dbsub').textContent = dbNote(cfg, dbData);
    ins = cfg.m === 'dawn' ? [] : dbInsights(cfg, dbData);
    if (ins.length) {
      t = '<div class="dbh">What your data says</div>';
      for (i = 0; i < ins.length; i++) { t += '<div class="dbi">' + esc(ins[i]) + '</div>'; }
    }
    return h + '<div class="dbch">' + dbChartHtml(cfg, dbData) + '</div>' + dbCmpHtml(cfg, dbData) + t;
  }
  $('dbsub').textContent = '';
  return h + '<div class="dbld">' + (dbFail ? 'Could not load this range. Tap a range button to try again.' : 'Loading…') + '</div>';
}
function renderDb() {
  if (!D) { return; }
  var keep = $('dbcard').scrollTop, c, x, h, cfg = dbCfg();
  $('dbnav').style.display = dbKind === 'chart' ? '' : 'none';
  $('dbpos').textContent = (dbIdx + 1) + ' / ' + CHARTS.length;
  if (dbKind === 'chart') {
    $('dbhead').textContent = (cfg && cfg.m === 'sens' && dbRange !== 'today') ? 'Temperature & air' : CHARTS[dbIdx].t;
    if (cfg) {
      h = dbPanel(cfg);
    } else {
      c = CHARTS[dbIdx].f();
      $('dbsub').textContent = c.n;
      h = c.h;
    }
    $('dbbody').innerHTML = h + dbLearn(LEARN[CHARTS[dbIdx].t]);
    if (cfg) { dbWire(cfg); }
  } else {
    x = lastTiles[dbIdx];
    $('dbhead').textContent = x[0];
    $('dbsub').textContent = '';
    h = '<div class="dbv">' + esc(x[1]) + '</div><div class="dbs">' + esc(x[2]) + '</div>' + (cfg ? dbPanel(cfg) : '');
    $('dbbody').innerHTML = h + dbLearn(LEARNT[dbIdx]);
    if (cfg) { dbWire(cfg); }
  }
  $('dbcard').scrollTop = keep;
}
function openDb(kind, idx) {
  dbOn = true; dbKind = kind; dbIdx = idx; dbData = null; dbFail = false; dbReq++; dbDay = ''; dbDayData = null; dbDReq++; dbSel = -1;
  var cfg = dbCfg();
  if (cfg) { dbRange = cfg.def; }
  $('dbcard').scrollTop = 0;
  $('dbstat').className = 'on';
  renderDb();
  dbLoad();
}
// next / previous chart inside the window (swipe or arrows)
function dbGo(dl) {
  if (!dbOn || dbKind !== 'chart') { return; }
  openDb('chart', (dbIdx + dl + CHARTS.length) % CHARTS.length);
}
$('dbprev').onclick = function () { dbGo(-1); };
$('dbnext').onclick = function () { dbGo(1); };
(function () {
  var sx = 0, sy = 0, c = $('dbcard');
  c.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; sy = e.touches[0].clientY; }, false);
  c.addEventListener('touchend', function (e) {
    var t = e.changedTouches[0], dx = t.clientX - sx, dy = t.clientY - sy;
    if (Math.abs(dx) > 60 && Math.abs(dx) > Math.abs(dy) * 1.5) { dbGo(dx < 0 ? 1 : -1); }
  }, false);
})();
function closeDb() { dbOn = false; dbReq++; dbSci = ''; dbSciName = ''; dbPickOpen = false; $('dbstat').className = ''; }
setInterval(function () { if (dbOn && dbCfg()) { dbLoad(); } }, 60000);
$('dbclose').onclick = closeDb;
$('dbstat').onclick = function (e) { if (e.target === this) { closeDb(); } };
// Tap the chart box (but not a tap-dot or the page dots) to open it.
$('chartbox').onclick = function (e) {
  var n = e.target, cl;
  while (n && n !== this) {
    cl = typeof n.className === 'string' ? ' ' + n.className + ' ' : '';
    if (n.id === 'cdots' || cl.indexOf(' mk ') >= 0) { return; }
    n = n.parentNode;
  }
  if (D) { openDb('chart', chartIdx); }
};
$('tiles').onclick = function (e) {
  var n = e.target, i;
  while (n && n !== this && !(n.getAttribute && n.getAttribute('data-i') !== null)) { n = n.parentNode; }
  if (!D || !n || n === this) { return; }
  i = parseInt(n.getAttribute('data-i'), 10);
  if (i === 6) { openWx(); } else if (lastTiles[i]) { openDb('tile', i); }
};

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
    handleEvents(D.events, D.recent);
    applyLan();
    countBeep();
    moonAlert();
    if (dbOn) { renderDb(); }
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
    if (best) { h += '<div class="s" style="font-size:11.5px;margin-top:6px">Most bird activity so far: <b>' + best.lo + '–' + (best.lo + 2) + '°C</b> (' + best.avg + ' detections per hour)</div>'; }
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
    if (j.lan === false) { paintListen(); return; }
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
// Visitors from outside the home network: Pi status is disabled (the server also refuses it).
function applyLan() {
  var off = D && D.lan === false, b = $('bpi');
  b.className = 'srow tap' + (off ? ' off' : '');
  b.getElementsByTagName('small')[0].textContent = off ? 'Home network only' : 'Temperature, memory, Wi-Fi, restart';
  if (off) { $('bsetdot').style.display = 'none'; }
}
$('bpi').onclick = function () { if (D && D.lan === false) { return; } closeSet(); piOn = true; $('pistat').className = 'on'; restartUI(0); loadPi(true); };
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
var EV_NOTES = { heard: [880], rare: [784, 1047, 1319], 'new': [523, 659, 784], 'return': [440, 659], season: [659, 988] };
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
function showBubble(ev, quiet) {
  var k = ev.kinds.length ? topKind(ev.kinds) : 'heard', labels = [], i;
  for (i = 0; i < ev.kinds.length; i++) { labels.push(EV_LABEL[ev.kinds[i]]); }
  if (!labels.length) { labels.push('Heard now'); }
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
  if (!quiet) { chime(k); }
}
function showMerged(list) {
  var box = $('bubbles'), el = document.createElement('div'), nm = [], i;
  for (i = 0; i < 3; i++) { nm.push(list[i].name); }
  el.className = 'bub heard';
  el.innerHTML = '<div class="bk">Heard now</div><div class="bn">' + list.length + ' birds heard</div><div class="bm">' + esc(nm.join(', ')) + ' and more</div><u>&times;</u>';
  var kill = function () { if (el.parentNode) { el.parentNode.removeChild(el); } };
  el.onclick = kill;
  box.appendChild(el);
  while (box.children.length > 3) { box.removeChild(box.firstChild); }
  setTimeout(kill, 9000);
  chime('heard');
}
function handleEvents(list, recent) {
  if (!list) { return; }
  var wasFirst = evFirst;
  for (var i = list.length - 1; i >= 0; i--) {
    var ev = list[i];
    if (seenEv[ev.key]) { continue; }
    seenEv[ev.key] = 1;
    if (!evFirst && alertsOn) { showBubble(ev); }
  }
  // Plain birds (no special tag): one bubble each; more than 3 new ones in a poll become one summary bubble.
  var fresh = [];
  for (i = (recent || []).length - 1; i >= 0; i--) {
    if (seenEv[recent[i].key]) { continue; }
    seenEv[recent[i].key] = 1;
    fresh.push(recent[i]);
  }
  if (!wasFirst && alertsOn && everyOn && fresh.length) {
    if (fresh.length > 3) { showMerged(fresh); }
    else { for (i = 0; i < fresh.length; i++) { showBubble(fresh[i], i > 0); } }
  }
  evFirst = false;
}
function alertUI() {
  $('bevery').className = 'sw' + (everyOn ? ' on' : '') + (alertsOn ? '' : ' off');
  $('balert').className = 'sw' + (alertsOn ? ' on' : '');
  $('bsound').className = 'sw' + (soundOn ? ' on' : '') + (alertsOn ? '' : ' off');
  $('bbeep').className = 'sw' + (beepOn ? ' on' : '');
  $('bmoon').className = 'sw' + (moonOn ? ' on' : '') + (alertsOn ? '' : ' off');
}
$('brefresh').onclick = function () { location.reload(); };
$('ball').onclick = function () { for (var i = 0; i < CHARTS.length; i++) { if (CHARTS[i].t === 'All birds heard') { openDb('chart', i); return; } } };
$('bset').onclick = function () { $('setstat').className = 'on'; };
function closeSet() { $('setstat').className = ''; }
$('setclose').onclick = closeSet;
$('setstat').onclick = function (e) { if (e.target === this) { closeSet(); } };
// Detection beep: n short beeps (max 3) when the day's detection count has grown since the last poll.
var everyOn = lsGet('bw_every', false), beepOn = lsGet('bw_beep', false), moonOn = lsGet('bw_moon', true), lastCount = null;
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
$('bevery').onclick = function () { everyOn = !everyOn; lsSet('bw_every', everyOn); alertUI(); };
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
var SCROLLABLE = { rlistA: 1, rlistB: 1, rfacts: 1, vinfo: 1, picard: 1, setcard: 1, wxcard: 1, nightlist: 1, nightchips: 1, dbcard: 1, dbpick: 1, dblife: 1 };
var PHONE = window.matchMedia ? window.matchMedia('(max-width:700px),(max-height:500px)') : { matches: false };
function placeTiles() {
  var t = $('tiles'), m = $('main');
  if (PHONE.matches) { if (t.parentNode !== m) { m.insertBefore(t, $('right')); } }
  else if (t.parentNode === m) { $('app').insertBefore(t, m); }
}
placeTiles();
if (PHONE.addListener) { PHONE.addListener(placeTiles); }
document.addEventListener('touchmove', function (e) {
  var n = e.target;
  if (PHONE.matches) { return; }   // phones scroll the whole page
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
