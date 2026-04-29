<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>TV Display - {{ $mosque->name }}</title>
<link rel="stylesheet" href="{{ asset('css/tv-display.css') }}">
</head>
<body>

<!-- ===== PRAYER ALERT OVERLAY ===== -->
<div class="prayer-alert" id="prayerAlert">
    <div class="pa-geo"></div>
    <div class="pa-content">
        <div class="pa-arabic">اَللهُ أَكْبَرُ اَللهُ أَكْبَرُ</div>
        <div class="pa-title" id="paTitle">WAKTU SHOLAT DZUHUR</div>
        <div class="pa-sub">TELAH TIBA</div>
        <div class="pa-line"></div>
        <div class="pa-iq-label">IQAMAH DALAM</div>
        <div class="pa-iq-time" id="paIqTime">10:00</div>
        <div class="pa-ayat">حَافِظُوا عَلَى الصَّلَوَاتِ وَالصَّلَاةِ الْوُسْطَىٰ</div>
        <div class="pa-ayat-tr">"Peliharalah semua sholat dan sholat wustha" (QS. Al-Baqarah: 238)</div>
    </div>
</div>

<div class="tv">
    <!-- BANNER -->
    <div class="banner">
        <div class="geo"></div>
        @if($mosque->logo)
            <img src="{{ asset('storage/'.$mosque->logo) }}" alt="Logo" style="height:38px;border-radius:4px;flex-shrink:0;position:relative;z-index:1">
        @endif
        <div class="banner-center">
            <h1>DEWAN KEMAKMURAN MASJID (DKM) {{ strtoupper($mosque->name) }}</h1>
            <div class="addr">{{ strtoupper($mosque->address ?? '') }}</div>
        </div>
        @if($mosque->logo)
            <img src="{{ asset('storage/'.$mosque->logo) }}" alt="Logo" style="height:38px;border-radius:4px;flex-shrink:0;position:relative;z-index:1">
        @endif
    </div>

    <!-- MAIN -->
    <div class="main">
        <!-- SIDEBAR -->
        <div class="sidebar">
            <div class="clock">
                <div class="clock-time" id="clockTime">--:--:--</div>
                <div class="clock-date" id="clockDate">-</div>
                <div class="clock-hijri" id="clockHijri">-</div>
            </div>
            <div class="fin">
                <div class="fin-head">
                    <h3>Laporan Keuangan</h3>
                    @if($finance)<div class="period">PERIODE {{ strtoupper($finance->period_label) }}</div>@endif
                </div>
                @if($finance)
                <div class="fin-rows">
                    <div class="fin-row"><span class="fl">Sisa Saldo<br>Kemarin</span><span class="fv">Rp<br>{{ number_format($finance->saldo_awal,0,',','.') }}</span></div>
                    <div class="fin-row"><span class="fl">Pemasukan</span><span class="fv plus">+ Rp {{ number_format($finance->pemasukan,0,',','.') }}</span></div>
                    <div class="fin-row"><span class="fl">Pengeluaran</span><span class="fv minus">- Rp {{ number_format($finance->pengeluaran,0,',','.') }}</span></div>
                    <div class="fin-row total"><span class="fl">Sisa Saldo</span><span class="fv">Rp {{ number_format($finance->sisa_saldo,0,',','.') }}</span></div>
                </div>
                @endif
            </div>
            <div class="nxt">
                <div class="nxt-lbl">Shalat Selanjutnya</div>
                <div class="nxt-name" id="nxtName">-</div>
                <div class="nxt-cd" id="nxtCd">--:--:--</div>
            </div>
        </div>

        <!-- SLIDES -->
        <div class="slides" id="slides">
            @foreach($slides as $i => $slide)
            @if($slide->type === 'announcement')
                {{-- Generate one slide per announcement --}}
                @forelse($announcements as $ai => $ann)
                <div class="slide s-ann" data-dur="{{ $slide->duration }}">
                    <div class="geo-bg"></div>
                    <div class="cnt">
                        <h2>{{ $ann->title }}</h2>
                        @if($ann->content)<div class="as">{!! nl2br(e(Str::before($ann->content, '|'))) !!}</div><div class="ab">{!! nl2br(e(Str::after($ann->content, '|'))) !!}</div>@endif
                        @if($ann->image)<img src="{{ asset('storage/'.$ann->image) }}" class="ai">@endif
                    </div>
                </div>
                @empty
                <div class="slide s-ann" data-dur="{{ $slide->duration }}">
                    <div class="geo-bg"></div>
                    <div class="cnt">
                        <h2>Selamat Datang</h2>
                        <div class="as">di {{ $mosque->name }}</div>
                    </div>
                </div>
                @endforelse
            @elseif($slide->type === 'imam')
            <div class="slide s-imam" data-dur="{{ $slide->duration }}">
                <div class="bg">ﷲ</div>
                <div class="geo-bg"></div>
                <div class="ih"><span class="arabic">أَئِمَّةُ الْمَسْجِدِ</span><h2>DEWAN IMAM</h2><div class="ih-line"></div></div>
                <div class="imam-g">
                    @foreach($imams as $imam)
                    <div class="imam-c">
                        <div class="imam-ph">
                            @if($imam->photo)<img src="{{ asset('storage/'.$imam->photo) }}" alt="{{ $imam->name }}">
                            @else<span class="ini">{{ strtoupper(substr($imam->name,0,1)) }}</span>@endif
                        </div>
                        <div class="imam-nm">{{ $imam->name }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
            @elseif($slide->type === 'khutbah')
            <div class="slide s-kh" data-dur="{{ $slide->duration }}">
                <div class="geo-bg"></div>
                <div class="deco-l">🕌</div><div class="deco-r">🕌</div>
                <div class="ih">
                    <span class="arabic">خُطْبَةُ الْجُمُعَةِ</span>
                    <h2>JADWAL<br>KHUTBAH JUM'AT</h2>
                    @if($sermon)<div class="sub">{{ $sermon->hijri_date }} / {{ $sermon->date->format('d M Y') }}</div>@endif
                    <div class="ih-line"></div>
                </div>
                @if($sermon)
                <div class="kh-tbl">
                    <div class="kh-r ri"><span class="kr">Imam</span><span class="ks">:</span><span class="kp">{{ $sermon->imam }}</span></div>
                    <div class="kh-r rk"><span class="kr">Khotib</span><span class="ks">:</span><span class="kp">{{ $sermon->khotib }}</span></div>
                    <div class="kh-r rm"><span class="kr">Muazin</span><span class="ks">:</span><span class="kp">{{ $sermon->muazin }}</span></div>
                </div>
                @endif
            </div>
            @elseif($slide->type === 'keuangan')
            <div class="slide s-keu" data-dur="{{ $slide->duration }}">
                <div class="geo-bg"></div>
                <div class="ih">
                    <span class="arabic">التَّقْرِيرُ الْمَالِيُّ</span>
                    <h2>LAPORAN KEUANGAN</h2>
                    <div class="sub">{{ strtoupper($mosque->name) }}</div>
                    @if($finance)<div class="sub2">PERIODE {{ strtoupper($finance->period_label) }}</div>@endif
                    <div class="ih-line"></div>
                </div>
                @if($finance)
                <div class="keu-tbl">
                    <div class="keu-r"><span class="keu-l">SISA SALDO PERIODE KEMARIN</span><span class="keu-v">Rp. {{ number_format($finance->saldo_awal,0,',','.') }}</span></div>
                    <div class="keu-r"><span class="keu-l">PEMASUKAN</span><span class="keu-v">Rp. {{ number_format($finance->pemasukan,0,',','.') }}</span></div>
                    <div class="keu-r"><span class="keu-l">PENGELUARAN</span><span class="keu-v">Rp. {{ number_format($finance->pengeluaran,0,',','.') }}</span></div>
                    <div class="keu-r tot"><span class="keu-l">SISA SALDO PERIODE SEKARANG</span><span class="keu-v">Rp. {{ number_format($finance->sisa_saldo,0,',','.') }}</span></div>
                </div>
                @else
                <div style="text-align:center;color:#fff;font-size:1rem;margin-top:20px;opacity:0.5">Belum ada data keuangan</div>
                @endif
            </div>
            @elseif($slide->type === 'profil')
            <div class="slide s-profil" data-dur="{{ $slide->duration }}">
                <div class="geo-bg"></div>
                <div class="profil-wrap">
                    <div class="profil-top">
                        @if($mosque->logo)
                        <img src="{{ asset('storage/'.$mosque->logo) }}" alt="Logo" class="profil-logo-img">
                        @endif
                        <div>
                            <h2 class="profil-name">{{ $mosque->name }}</h2>
                            <div class="profil-addr">{{ $mosque->address }}</div>
                        </div>
                    </div>
                    <div class="profil-line"></div>
                    <div class="profil-title">STRUKTUR DEWAN KEMAKMURAN MASJID</div>
                    @if($dkmMembers->count())
                    <div class="dkm-grid">
                        @foreach($dkmMembers as $dkm)
                        <div class="dkm-card">
                            <div class="dkm-photo">
                                @if($dkm->photo)
                                    <img src="{{ asset('storage/'.$dkm->photo) }}" alt="{{ $dkm->name }}">
                                @else
                                    <span class="dkm-ini">{{ strtoupper(substr($dkm->name,0,1)) }}</span>
                                @endif
                            </div>
                            <div class="dkm-name">{{ $dkm->name }}</div>
                            <div class="dkm-pos">{{ $dkm->position }}</div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div style="text-align:center;color:#fff;font-size:0.9rem;margin-top:15px;opacity:0.5">Belum ada data anggota DKM</div>
                    @endif
                </div>
            </div>
            @endif
            @endforeach

            {{-- === AYAT / HADITS SLIDE (auto-generated) === --}}
            <div class="slide s-ayat" data-dur="12">
                <div class="geo-bg"></div>
                <div class="ayat-wrap">
                    <div class="ayat-arabic" id="ayatArabic"></div>
                    <div class="ayat-line"></div>
                    <div class="ayat-indo" id="ayatIndo"></div>
                    <div class="ayat-ref" id="ayatRef"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- PRAYER BAR -->
    <div class="pbar" id="pbar">
        @if($prayerTime)
        @foreach(['Imsak'=>['key'=>'imsak','m'=>1],'Subuh'=>['key'=>'subuh','m'=>0],'Terbit'=>['key'=>'terbit','m'=>1],'Dzuhur'=>['key'=>'dzuhur','m'=>0],'Ashar'=>['key'=>'ashar','m'=>0],'Maghrib'=>['key'=>'maghrib','m'=>0],'Isya'=>['key'=>'isya','m'=>0]] as $lbl=>$c)
        <div class="pi {{ $c['m']?'minor':'' }}" data-time="{{ $prayerTime->{$c['key']} ?? '' }}" data-name="{{ $lbl }}">
            <div class="pn">{{ $lbl }}</div>
            <div class="pt">{{ $prayerTime->{$c['key']} ? \Carbon\Carbon::parse($prayerTime->{$c['key']})->format('H:i') : '--:--' }}</div>
        </div>
        @endforeach
        @endif
    </div>

    <!-- RUNNING TEXT -->
    <div class="rfoot">
        <div class="rtxt">{{ $runningTexts->pluck('text')->implode('   ۞   ') }}</div>
    </div>
</div>

<script>
/* === AYAT / HADITS DATA === */
const ayatList=[
{ar:'وَأَقِيمُوا الصَّلَاةَ وَآتُوا الزَّكَاةَ وَارْكَعُوا مَعَ الرَّاكِعِينَ',id:'"Dan dirikanlah sholat, tunaikanlah zakat, dan rukuklah bersama orang-orang yang rukuk."',ref:'QS. Al-Baqarah: 43'},
{ar:'إِنَّ الصَّلَاةَ كَانَتْ عَلَى الْمُؤْمِنِينَ كِتَابًا مَوْقُوتًا',id:'"Sesungguhnya sholat itu adalah kewajiban yang ditentukan waktunya atas orang-orang yang beriman."',ref:'QS. An-Nisa: 103'},
{ar:'وَاسْتَعِينُوا بِالصَّبْرِ وَالصَّلَاةِ ۚ وَإِنَّهَا لَكَبِيرَةٌ إِلَّا عَلَى الْخَاشِعِينَ',id:'"Jadikanlah sabar dan sholat sebagai penolongmu. Sesungguhnya yang demikian itu sungguh berat, kecuali bagi orang-orang yang khusyuk."',ref:'QS. Al-Baqarah: 45'},
{ar:'ادْعُونِي أَسْتَجِبْ لَكُمْ',id:'"Berdoalah kepada-Ku, niscaya akan Kuperkenankan bagimu."',ref:'QS. Al-Mu\'min: 60'},
{ar:'وَمَنْ يَتَوَكَّلْ عَلَى اللَّهِ فَهُوَ حَسْبُهُ',id:'"Dan barangsiapa bertawakal kepada Allah, niscaya Allah akan mencukupkan keperluannya."',ref:'QS. At-Talaq: 3'},
{ar:'إِنَّ اللَّهَ مَعَ الصَّابِرِينَ',id:'"Sesungguhnya Allah bersama orang-orang yang sabar."',ref:'QS. Al-Baqarah: 153'},
{ar:'فَاذْكُرُونِي أَذْكُرْكُمْ وَاشْكُرُوا لِي وَلَا تَكْفُرُونِ',id:'"Maka ingatlah kepada-Ku, niscaya Aku ingat pula kepadamu. Bersyukurlah kepada-Ku dan janganlah kamu mengingkari nikmat-Ku."',ref:'QS. Al-Baqarah: 152'},
{ar:'وَلَا تَيْأَسُوا مِنْ رَوْحِ اللَّهِ',id:'"Dan jangan kamu berputus asa dari rahmat Allah."',ref:'QS. Yusuf: 87'},
{ar:'إِنَّمَا الْأَعْمَالُ بِالنِّيَّاتِ وَإِنَّمَا لِكُلِّ امْرِئٍ مَا نَوَى',id:'"Sesungguhnya setiap amalan tergantung pada niatnya, dan setiap orang akan mendapatkan sesuai niatnya."',ref:'HR. Bukhari & Muslim'},
{ar:'خَيْرُكُمْ مَنْ تَعَلَّمَ الْقُرْآنَ وَعَلَّمَهُ',id:'"Sebaik-baik kalian adalah yang mempelajari Al-Quran dan mengajarkannya."',ref:'HR. Bukhari'}
];
let ayatIdx=0;
function rotateAyat(){
    const a=ayatList[ayatIdx%ayatList.length];
    document.getElementById('ayatArabic').textContent=a.ar;
    document.getElementById('ayatIndo').textContent=a.id;
    document.getElementById('ayatRef').textContent='— '+a.ref+' —';
    ayatIdx++;
}
rotateAyat();

/* === HIJRI === */
function toH(d){
    const jd=Math.floor((d.getTime()/864e5)+2440587.5);
    let l=jd-1948440+10632,n=Math.floor((l-1)/10631);l=l-10631*n+354;
    const j=(Math.floor((10985-l)/5316))*(Math.floor((50*l)/17719))+(Math.floor(l/5765))*(Math.floor((43*l)/15238));
    l=l-(Math.floor((30-j)/15))*(Math.floor((17719*j)/50))-(Math.floor(j/16))*(Math.floor((15238*j)/43))+29;
    const m=Math.floor((24*l)/709),dy=l-Math.floor((709*m)/24),y=30*n+j-30;
    const hm=['Muharram','Safar',"Rabi'ul Awwal","Rabi'ul Tsani",'Jumadil Awwal','Jumadil Tsani','Rajab',"Sya'ban",'Ramadan','Syawal',"Dzulqa'dah",'Dzulhijjah'];
    return dy+' '+hm[m-1]+' '+y+' H';
}
function tick(){
    const n=new Date(),p=s=>String(s).padStart(2,'0');
    document.getElementById('clockTime').textContent=p(n.getHours())+'.'+p(n.getMinutes())+'.'+p(n.getSeconds());
    const dn=['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'],mn=['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    document.getElementById('clockDate').textContent=dn[n.getDay()]+', '+n.getDate()+' '+mn[n.getMonth()]+' '+n.getFullYear();
    document.getElementById('clockHijri').textContent=toH(n);
}
setInterval(tick,1000);tick();

/* === SLIDES (with ayat rotation) === */
const sl=document.querySelectorAll('.slide');let ci=0;
function show(i){
    sl.forEach(s=>s.classList.remove('on'));
    if(sl[i]){
        sl[i].classList.add('on');
        if(sl[i].classList.contains('s-ayat')) rotateAyat();
    }
}
if(sl.length>1){
    function nx(){ci=(ci+1)%sl.length;show(ci);setTimeout(nx,(sl[ci].dataset.dur||10)*1e3);}
    setTimeout(nx,(sl[0].dataset.dur||10)*1e3);
}
if(sl.length>0) show(0);

/* === NEXT PRAYER COUNTDOWN === */
const pis=document.querySelectorAll('.pi');
const IQAMAH_MINUTES=10;
let alertActive=false, alertPrayerName='', alertEndTime=0;

function upNP(){
    const n=new Date();
    const nm=n.getHours()*60+n.getMinutes();
    const ns=n.getSeconds();
    const nowTotal=nm*60+ns;
    let nextName=null,nextMin=Infinity;

    pis.forEach(it=>{
        const t=it.dataset.time, na=it.dataset.name;
        if(!t||na==='Terbit'||na==='Imsak') return;
        const parts=t.split(':');
        const mi=parseInt(parts[0])*60+parseInt(parts[1]);

        // Check if prayer time just arrived (within 1 minute window) → trigger alert
        const prayerSec=mi*60;
        const diff=nowTotal-prayerSec;
        if(diff>=0 && diff<60 && !alertActive && alertPrayerName!==na){
            triggerAlert(na, IQAMAH_MINUTES);
        }

        if(mi>nm && mi<nextMin){
            nextMin=mi; nextName=na;
        }
        it.classList.remove('act');
    });

    if(!nextName){
        nextName='Subuh';
        const sb=document.querySelector('.pi[data-name="Subuh"]');
        if(sb && sb.dataset.time){
            const p=sb.dataset.time.split(':');
            nextMin=1440+parseInt(p[0])*60+parseInt(p[1]);
        } else { nextMin=1440+300; }
    }

    pis.forEach(it=>{ if(it.dataset.name===nextName) it.classList.add('act'); });
    document.getElementById('nxtName').textContent=nextName.toUpperCase();

    let diffMin=nextMin-nm;
    if(diffMin<0) diffMin+=1440;
    const diffSec=(diffMin*60)-ns;
    const h=Math.floor(diffSec/3600);
    const m=Math.floor((diffSec%3600)/60);
    const s=diffSec%60;
    document.getElementById('nxtCd').textContent=
        String(h).padStart(2,'0')+':'+String(m).padStart(2,'0')+':'+String(Math.max(0,s)).padStart(2,'0');
}
setInterval(upNP,1000);upNP();

/* === PRAYER ALERT === */
const paEl=document.getElementById('prayerAlert');
const paTitle=document.getElementById('paTitle');
const paIq=document.getElementById('paIqTime');

function triggerAlert(name, iqMinutes){
    alertActive=true;
    alertPrayerName=name;
    alertEndTime=Date.now()+(iqMinutes*60*1000);
    paTitle.textContent='WAKTU SHOLAT '+name.toUpperCase();
    paEl.classList.add('on');
    updateIqamah();
}

function updateIqamah(){
    if(!alertActive) return;
    const remain=Math.max(0, Math.floor((alertEndTime-Date.now())/1000));
    if(remain<=0){
        alertActive=false;
        paEl.classList.remove('on');
        return;
    }
    const m=Math.floor(remain/60);
    const s=remain%60;
    paIq.textContent=String(m).padStart(2,'0')+':'+String(s).padStart(2,'0');
}
setInterval(updateIqamah,1000);

setInterval(()=>{location.reload();},{{ ($mosque->fetch_interval ?? 60) * 1000 }});
</script>
</body>
</html>
