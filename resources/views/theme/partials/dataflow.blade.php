<div class="bd-flow" data-reveal>
    <svg viewBox="0 0 1100 380" role="img" aria-label="Live data flow from lab analyzers through the integration engine to the LIS, doctor chamber and patient report">
        <defs>
            <linearGradient id="fg" x1="0" x2="1"><stop offset="0" stop-color="#6366f1"/><stop offset="1" stop-color="#22d3ee"/></linearGradient>
            <path id="p1" d="M205 70 C 300 70, 330 190, 430 190"/><path id="p2" d="M205 190 L430 190"/><path id="p3" d="M205 310 C 300 310, 330 190, 430 190"/>
            <path id="p4" d="M610 190 L 720 190"/>
            <path id="p5" d="M900 190 C 960 190, 960 70, 1010 70"/><path id="p6" d="M900 190 L1010 190"/><path id="p7" d="M900 190 C 960 190, 960 310, 1010 310"/>
        </defs>
        @foreach (['p1','p2','p3','p4','p5','p6','p7'] as $p)<use href="#{{ $p }}" class="bd-wire"/>@endforeach
        @foreach ([['p1',0],['p2',.6],['p3',1.2],['p4',.3],['p5',1],['p6',.2],['p7',1.5]] as [$p,$d])
            <circle r="5" class="bd-packet"><animateMotion dur="2.4s" begin="{{ $d }}s" repeatCount="indefinite"><mpath href="#{{ $p }}"/></animateMotion></circle>
        @endforeach
        @foreach ([[30,'Hematology','analyzer',70],[30,'Chemistry','analyzer',190],[30,'Urine / immuno','analyzer',310]] as [$x,$a,$b,$y])
            <g class="bd-node"><rect x="{{ $x }}" y="{{ $y-34 }}" width="175" height="68" rx="16"/><text x="{{ $x+20 }}" y="{{ $y-4 }}" class="t1">{{ $a }}</text><text x="{{ $x+20 }}" y="{{ $y+18 }}" class="t2">{{ $b }} &middot; ASTM / HL7</text></g>
        @endforeach
        <g class="bd-node hub"><rect x="430" y="140" width="180" height="100" rx="20"/><text x="520" y="183" class="t1" text-anchor="middle">Integration engine</text><text x="520" y="206" class="t2" text-anchor="middle">Mirth Connect</text></g>
        <g class="bd-node hub"><rect x="720" y="130" width="180" height="120" rx="20"/><text x="810" y="180" class="t1" text-anchor="middle">Cloud LIS</text><text x="810" y="203" class="t2" text-anchor="middle">multi-tenant &middot; secure</text></g>
        @foreach ([['Doctor chamber','e-prescription',70],['Patient report','web / SMS / print',190],['Billing / store','invoice / stock',310]] as [$a,$b,$y])
            <g class="bd-node out"><rect x="1010" y="{{ $y-34 }}" width="90" height="68" rx="16"/><text x="1055" y="{{ $y+5 }}" class="t3" text-anchor="middle">{{ explode(' ',$a)[0] }}</text></g>
        @endforeach
    </svg>
    <div class="bd-outs">
        <span><b>Doctor</b>chamber &amp; e-prescription</span><span><b>Patient</b>report by web, SMS or print</span><span><b>Billing</b>invoice &amp; store stock</span>
    </div>
    <div class="bd-term" aria-hidden="true"><div class="bd-term-bar"><i></i><i></i><i></i><span>live data flow &middot; illustrative simulation</span></div><div class="bd-term-body" id="bdTerm"></div></div>
</div>
