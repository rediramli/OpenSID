<ul class="nav nav-tabs" style="margin-bottom: 15px;">
    <li class="{{ ($tab ?? '') === 'pagu' ? 'active' : '' }}">
        <a href="{{ ci_route('keuangan.perencanaan') }}"><i class="fa fa-money"></i> Pagu Indikatif</a>
    </li>
    <li class="{{ ($tab ?? '') === 'usulan' ? 'active' : '' }}">
        <a href="{{ ci_route('keuangan.perencanaan.usulan') }}"><i class="fa fa-list-alt"></i> Bank Usulan</a>
    </li>
    <li class="{{ ($tab ?? '') === 'rkpdes' ? 'active' : '' }}">
        <a href="{{ ci_route('keuangan.perencanaan.rkpdes') }}"><i class="fa fa-table"></i> Matriks RKPDes</a>
    </li>
</ul>
