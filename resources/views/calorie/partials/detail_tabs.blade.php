{{-- 詳細画面の切り替えタブ（同じ日の 熱量 / 運動量・体重 を行き来する） --}}
{{-- 引数: $tgtdate (対象日), $active ('calorie' または 'physical') --}}
@php
    $tabDate = \Carbon\Carbon::parse($tgtdate)->format('Y-m-d');
@endphp
<ul class="nav nav-pills justify-content-center mb-3">
    <li class="nav-item">
        <a class="nav-link {{ $active === 'calorie' ? 'active' : '' }}"
           href="{{ route('calorie.show', ['tgtdate' => $tabDate]) }}"
           @if ($active === 'calorie') aria-current="page" @endif>熱量</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $active === 'physical' ? 'active' : '' }}"
           href="{{ route('calorie.showphysical', ['tgtdate' => $tabDate]) }}"
           @if ($active === 'physical') aria-current="page" @endif>運動量・体重</a>
    </li>
</ul>
