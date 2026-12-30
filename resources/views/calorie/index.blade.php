@extends('layouts.app')

@section('content')
<?php
// 年度データの準備
$years = [];
$currentYear = date('Y');
for ($i = $currentYear; $i >= 2023; $i--) {
    $years[] = $i;
}

// 摂取熱量カテゴリ
$cate_data="";
//戻りがオブジェクト型
foreach($categories as $val){
    $cate_data .= "<option value='". $val->cateid;
    $cate_data .= "'>". $val->catename. "</option>";
}
// 運動量・体重カテゴリ
$physical_cate_data="";
//戻りがオブジェクト型
foreach($physical_categories as $val){
    $physical_cate_data .= "<option value='". $val->physical_cateid;
    $physical_cate_data .= "'>". $val->physical_catename. "</option>";
}
?>

<!-- PCでは最大900pxで中央寄せ（moneybattleと同じ幅） -->
<div class="calorie-page">
<div class="mx-auto col-12" style="text-align:center;">
    <div><h3>食べすぎやろ</h3></div>
    <div><h4><small>目標:<strong>1450kcal</strong></small></h4></div>
</div>

<!-- 週次バジェット・ストリークのダッシュボード -->
<div class="px-5 px-md-3 mb-3">
    <div class="row">
        <!-- 今週の予算 -->
        <div class="col-md-4 mb-2">
            <div class="card h-100">
                <div class="card-body py-2">
                    <div class="text-muted small">今週の予算（第{{ $currentWeek }}週）</div>
                    <div class="d-flex align-items-baseline">
                        @if ($weekRemaining >= 0)
                            <h3 class="mb-1 text-success">残り {{ number_format($weekRemaining) }}</h3>
                        @else
                            <h3 class="mb-1 text-danger">{{ number_format(abs($weekRemaining)) }} 超過</h3>
                        @endif
                        <span class="ml-1">kcal</span>
                    </div>
                    @php
                        $usedPercent = $weekBudget > 0 ? min(100, round($weekConsumed / $weekBudget * 100)) : 0;
                    @endphp
                    <div class="progress mb-1" style="height: 10px;">
                        <div class="progress-bar {{ $weekRemaining >= 0 ? 'bg-success' : 'bg-danger' }}"
                             role="progressbar" style="width: {{ $usedPercent }}%;"
                             aria-valuenow="{{ $usedPercent }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="text-muted small">
                        摂取 {{ number_format($weekConsumed) }} / 予算 {{ number_format($weekBudget) }} kcal
                        （基礎代謝1450×7日 + 運動 {{ number_format($weekExercise) }}）
                    </div>
                </div>
            </div>
        </div>
        <!-- ストリーク -->
        <div class="col-md-4 mb-2">
            <div class="card h-100">
                <div class="card-body py-2">
                    <div class="text-muted small">連続達成ストリーク</div>
                    <div class="d-flex align-items-baseline">
                        <h3 class="mb-1">🔥 {{ $currentStreak }}</h3><span class="ml-1">日連続</span>
                    </div>
                    <div class="text-muted small">自己ベスト: {{ $bestStreak }}日</div>
                </div>
            </div>
        </div>
        <!-- 今週の達成日数 -->
        <div class="col-md-4 mb-2">
            <div class="card h-100">
                <div class="card-body py-2">
                    <div class="text-muted small">今週の達成</div>
                    <div class="d-flex align-items-baseline">
                        <h3 class="mb-1">{{ $weekAchieved }} / {{ $weekElapsedDays }}</h3><span class="ml-1">日</span>
                    </div>
                    <div class="text-muted small">達成 = 確定摂取熱量が0以下</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- タブ全体を余白付きで囲む -->
<div class="px-5 px-md-3">
    <!-- タブナビゲーション -->
    <ul class="nav nav-tabs" id="yearTabs" role="tablist">
        @foreach ($yearlyData as $year => $items)
            <li class="nav-item">
                <a class="nav-link {{
                        (request()->has('page_'.$year) ||
                        (!request()->hasAny(array_map(function($y) { return 'page_'.$y; }, array_keys($yearlyData))) && $year == date('Y')))
                        ? 'active' : ''
                    }}"
                   id="y{{ $year }}-tab"
                   data-toggle="tab"
                   href="#y{{ $year }}"
                   role="tab"
                   aria-controls="y{{ $year }}"
                   aria-selected="{{
                        (request()->has('page_'.$year) ||
                        (!request()->hasAny(array_map(function($y) { return 'page_'.$y; }, array_keys($yearlyData))) && $year == date('Y')))
                        ? 'true' : 'false'
                    }}">
                    {{ $year }}年
                </a>
            </li>
        @endforeach
    </ul>
</div>

<!-- タブコンテンツ（年間の草グラフ） -->
<div class="tab-content" id="yearTabContent">
    @foreach ($yearlyData as $year => $paginatedItems)
        <div class="tab-pane fade {{
                (request()->has('page_'.$year) ||
                (!request()->hasAny(array_map(function($y) { return 'page_'.$y; }, array_keys($yearlyData))) && $year == date('Y')))
                ? 'show active' : ''
            }}"
             id="y{{ $year }}"
             role="tabpanel"
             aria-labelledby="y{{ $year }}-tab">

            <!-- 達成度ヒートマップ（草カレンダー） -->
            <div class="px-5 px-md-3 mt-3">
                @include('calorie.partials.heatmap', [
                    'year' => $year,
                    'data' => $heatmapData[$year] ?? [],
                ])
            </div>
        </div>
    @endforeach
</div>

<!-- 月カレンダー（前月/翌月で ?ym=YYYY-MM を切替） -->
<div class="px-2 px-md-3 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <a class="btn btn-outline-secondary btn-sm" href="{{ url('/calorie') }}?ym={{ $prevYm }}">前月</a>
        <h4 class="mb-0">{{ $calYear }}年{{ str_pad($calMonth, 2, '0', STR_PAD_LEFT) }}月</h4>
        <a class="btn btn-outline-secondary btn-sm" href="{{ url('/calorie') }}?ym={{ $nextYm }}">翌月</a>
    </div>

    <div class="cal">
        <div class="cal__row cal__head">
            <div class="cal__cell cal__cell--head cal-sun">日</div>
            <div class="cal__cell cal__cell--head">月</div>
            <div class="cal__cell cal__cell--head">火</div>
            <div class="cal__cell cal__cell--head">水</div>
            <div class="cal__cell cal__cell--head">木</div>
            <div class="cal__cell cal__cell--head">金</div>
            <div class="cal__cell cal__cell--head cal-sat">土</div>
        </div>
        @foreach ($calWeeks as $week)
            <div class="cal__row">
                @foreach ($week as $cell)
                    @php
                        $cls = 'cal__cell cal__day';
                        if (!$cell['inMonth']) $cls .= ' is-other';
                        if ($cell['dow'] === 0) $cls .= ' cal-sun';
                        if ($cell['dow'] === 6) $cls .= ' cal-sat';
                        if ($cell['isToday']) $cls .= ' is-today';
                    @endphp
                    @if ($cell['inMonth'])
                        <a href="{{ url('/calorie/show/'.$cell['date']) }}" class="{{ $cls }}">
                            <span class="cal__num">{{ $cell['day'] }}</span>
                            @if ($cell['hasData'])
                                <span class="cal__sum">{{ number_format($cell['sum']) }}</span>
                                <span class="cal__conf {{ $cell['confirmed'] > 0 ? 'is-over' : '' }}">{{ number_format($cell['confirmed']) }}</span>
                            @endif
                        </a>
                    @else
                        <div class="{{ $cls }}"><span class="cal__num">{{ $cell['day'] }}</span></div>
                    @endif
                @endforeach
            </div>
        @endforeach
    </div>
    <div class="text-muted small mt-1">
        上段：摂取熱量合計／下段：確定摂取熱量（<span style="color:#e05252;font-weight:bold;">赤字</span>＝0超）　マスをタップでその日の熱量詳細へ
    </div>
</div>
</div>
<script type="text/javascript">
    $(function(){
      setTimeout(function () {
          //保存後に画面がリダイレクトされることを利用している
          $('#alert').fadeOut(3000);
      }, 3000);

      $('.datepicker.datepicker-dropdown').datepicker({
          language: 'ja',
          format: 'yyyy/mm/dd',
          beforeShow: function(input, inst){
              setTimeout(function(){
                  $('#tgtdate')
                      .css(
                          'z-index',
                          String(parseInt($(input).parents('.modal').css('z-index'),10) + 1)
                      );
              },0);
          }
      });
      function formatDate(dateString) {
                  const date = new Date(dateString);
                  const year = date.getFullYear();
                  const month = String(date.getMonth() + 1).padStart(2, '0');
                  const day = String(date.getDate()).padStart(2, '0');
                  return `${year}-${month}-${day}`;
      }
      $('#openMaxCalorieModal').on('show.bs.modal', function() {
          $.ajax({
              url: '{{ route('calorie.max') }}', // 相対パスを使用
              method: 'GET',
              dataType: 'json',
              success: function(data) {
                  console.log('Data received:', data); // デバッグ用にレスポンスをログに出力
                  if (!Array.isArray(data)) {
                      console.error('Expected an array but got something else');
                      return;
                  }
                  const list = $('#maxCalorieList');
                  list.empty();
                  data.forEach(item => {
                      const formattedDate = formatDate(item['tgtdate']);
                      const row = $(`
                          <tr>
                              <td>${formattedDate}</td>
                              <td>${item['maxcalorie']}</td>
                          </tr>
                      `);
                      list.append(row);
                  });
              },
              error: function(jqXHR, textStatus, errorThrown) {
                  console.error('There was a problem with the ajax operation:', textStatus, errorThrown);
              }
          });
      });

      $('#openMaxStepsModal').on('show.bs.modal', function() {
          $.ajax({
              url: '{{ route('calorie.steps') }}', // 相対パスを使用
              method: 'GET',
              dataType: 'json',
              success: function(data) {
                  console.log('Data received:', data); // デバッグ用にレスポンスをログに出力
                  if (!Array.isArray(data)) {
                      console.error('Expected an array but got something else');
                      return;
                  }
                  const list = $('#maxStepsList');
                  list.empty();
                  data.forEach(item => {
                      const formattedDate = formatDate(item['tgt_physical_date']);
                      const row = $(`
                          <tr>
                              <td>${formattedDate}</td>
                              <td>${item['maxsteps']}</td>
                          </tr>
                      `);
                      list.append(row);
                  });
              },
              error: function(jqXHR, textStatus, errorThrown) {
                  console.error('There was a problem with the ajax operation:', textStatus, errorThrown);
              }
          });
      });

      $('#openMaxDistanceModal').on('show.bs.modal', function() {
          $.ajax({
              url: '{{ route('calorie.distance') }}', // 相対パスを使用
              method: 'GET',
              dataType: 'json',
              success: function(data) {
                  console.log('Data received:', data); // デバッグ用にレスポンスをログに出力
                  if (!Array.isArray(data)) {
                      console.error('Expected an array but got something else');
                      return;
                  }
                  const list = $('#maxDistanceList');
                  list.empty();
                  data.forEach(item => {
                      const formattedDate = formatDate(item['tgt_physical_date']);
                      const row = $(`
                          <tr>
                              <td>${formattedDate}</td>
                              <td>${item['maxdistance']}</td>
                          </tr>
                      `);
                      list.append(row);
                  });
              },
              error: function(jqXHR, textStatus, errorThrown) {
                  console.error('There was a problem with the ajax operation:', textStatus, errorThrown);
              }
          });
      });

    });
    $('.datepicker').datepicker({
      // オプションを設定
      language:'ja', // 日本語化
      format: 'yyyy/mm/dd', // 日付表示をyyyy/mm/ddにフォーマット
    });
  </script>
  <style>
      .no-bullets {
          list-style-type: none;
          padding-left: 0; /* インデントを削除する場合 */
      }

      /* 画面全体の幅 */
      .calorie-page {
          max-width: 900px;
          margin: 0 auto;
      }

      /* 達成度ヒートマップ（草カレンダー） */
      .heatmap-scroll {
          overflow-x: auto;
          padding-bottom: 4px;
      }
      .heatmap-months {
          position: relative;
          height: 16px;
          font-size: 11px;
          color: #6c757d;
      }
      .heatmap-months span {
          position: absolute;
          top: 0;
          white-space: nowrap;
      }
      .heatmap-grid {
          display: grid;
          grid-auto-flow: column;
          grid-template-rows: repeat(7, 12px);
          grid-auto-columns: 12px;
          gap: 3px;
          width: max-content;
      }
      .hm-cell {
          width: 12px;
          height: 12px;
          border-radius: 2px;
      }
      .hm-empty { background: transparent; }
      .hm-none  { background: #ebedf0; }
      .hm-g1    { background: #9be9a8; }
      .hm-g2    { background: #40c463; }
      .hm-g3    { background: #216e39; }
      .hm-r1    { background: #ffb3b3; }
      .hm-r2    { background: #e05252; }
      .heatmap-legend {
          display: flex;
          align-items: center;
          gap: 3px;
          margin-top: 6px;
          font-size: 11px;
      }

      /* 月カレンダー */
      .cal {
          border: 1px solid #dee2e6;
          border-radius: 6px;
          overflow: hidden;
      }
      .cal__row {
          display: grid;
          grid-template-columns: repeat(7, minmax(0, 1fr)); /* 数字の桁数に関係なく7列を均等幅にする */
      }
      .cal__cell {
          border-right: 1px solid #eee;
          border-bottom: 1px solid #eee;
      }
      .cal__row:last-child .cal__cell { border-bottom: none; }
      .cal__cell:last-child { border-right: none; }
      .cal__cell--head {
          text-align: center;
          padding: 6px 0;
          font-weight: bold;
          background: #f7f7f7;
      }
      .cal__day {
          display: flex;
          flex-direction: column;
          align-items: flex-end;
          min-height: 78px;
          padding: 4px 6px;
          text-decoration: none;
          color: inherit;
      }
      a.cal__day:hover { background: #f0f7ff; text-decoration: none; color: inherit; }
      .cal__day.is-other { background: #fafafa; color: #ccc; }
      .cal__day.is-today { outline: 2px solid #4a90d9; outline-offset: -2px; }
      .cal__num { align-self: flex-start; font-weight: bold; }
      .cal__sum  { font-size: 0.95rem; color: #216e39; }
      .cal__conf { font-size: 0.95rem; color: #216e39; }
      .cal__conf.is-over { color: #e05252; font-weight: bold; }
      .cal-sun { color: red; }
      .cal-sat { color: blue; }
      .cal__day.cal-sun .cal__num { color: red; }
      .cal__day.cal-sat .cal__num { color: blue; }
      /* スマホでは数字が収まるよう余白と文字を小さくする */
      @media (max-width: 767.98px) {
          .cal__day { min-height: 68px; padding: 4px 3px; }
          .cal__sum, .cal__conf { font-size: 0.75rem; }
      }
  </style>
@endsection
