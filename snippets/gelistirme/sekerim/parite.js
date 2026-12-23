const m=require('./motor.js'), cp=require('child_process');
let R=1; const r=n=>{R=(R*16807)%2147483647;return R%n;};
function tahta(){ let s=''; for(let i=0;i<64;i++){const t=r(100); s+= t<5?'#':t<15?'j':t<19?'J':t<24?'i':t<27?'b':t<31?'k':t<33?'K':'.';} return {m:s,r:3+r(4),h:30+r(20),g:{j:1,c:[[r(3),10+r(30)]]}}; }
const tests=[], js=[]; let moves=0, sp={};
for(let n=0;n<+process.argv[2]||0;n++){
  const b=tahta(), seed=r(2000000000), pm=r(3)===0, g=m.yeni(b,seed), ml=[];
  while(!g.bitti && ml.length<60){
    const t=r(100); let mv;
    if(t<4){ let c=[]; for(let i=0;i<64;i++) if(!g.bos[i]&&(g.c[i]!==-1||g.kutu[i])) c.push(i); mv=[-1,c[r(c.length)]]; }
    else if(t<6) mv=[-2,0];
    else { const l=m.hamleler(g); if(!l.length) break; let oz=l.filter(x=>g.o[x[0]]||g.o[x[1]]); mv = oz.length&&r(2)? oz[r(oz.length)] : l[r(l.length)]; if(r(2)) mv=[mv[1],mv[0]]; }
    if(mv[0]>=0 && g.o[mv[0]] && g.o[mv[1]]) sp[[g.o[mv[0]],g.o[mv[1]]].sort().join('+')]=1;
    else if(mv[0]>=0 && (g.o[mv[0]]===4||g.o[mv[1]]===4)) sp['0+4']=1;
    if(!m.oyna(g,mv,null,pm)) { console.log('reject',mv); process.exit(1); } ml.push(mv); moves++;
  }
  tests.push({b,seed,pm,m:ml}); js.push([true,g.puan,!!g.kazandi,g.hamle,g.c.join(','),g.o.join(','),g.j.join(''),g.top.join(','),g.s]);
}
const php=JSON.parse(cp.execSync('php '+__dirname+'/parite.php',{input:JSON.stringify(tests),maxBuffer:1<<28}));
let bad=0; js.forEach((a,i)=>{ if(JSON.stringify(a)!==JSON.stringify(php[i])){ if(bad++<3) console.log(i,a,php[i]); } });
console.log('oyun',js.length,'hamle',moves,'fark',bad,'özel birleşimler',Object.keys(sp).join(' '));
