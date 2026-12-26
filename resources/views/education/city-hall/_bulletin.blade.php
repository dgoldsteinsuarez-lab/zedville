{{-- City Hall's economic bulletin: the small town's figures (App\Services\CityBulletin), one idea per slide. --}}
@php
    $pct = fn ($n) => \App\Services\PriceRise::pct($n, false);
    $monthName = $bulletin['month']->locale(app()->getLocale())->isoFormat('MMMM');
    $explain = !\App\Support\Hybrid::on();

    $rule = \App\Services\CityBulletin::RULE;
    $number = fn ($n) => \App\Support\Money::number($n, 0);

    $slides = [
        [
            'color' => '#185FA5', 'title' => __('cityhall.citizens_economy') . ' · ' . \Illuminate\Support\Str::ucfirst($monthName),
            'headline' => __('cityhall.inhabitants', ['count' => $number($bulletin['inhabitants'])]),
            'text' => $explain ? __('cityhall.citizens_text', ['jobs' => $number($bulletin['with_job'])]) : null,
            'chips' => [
                ['blue', __('cityhall.total_citizens'), $number($bulletin['inhabitants'])],
                ['green', __('cityhall.comes_in'), \App\Support\Money::short($bulletin['income'])],
                ['amber', __('cityhall.' . ($bulletin['month']->isSameMonth(now()) ? 'spent_so_far' : 'spent')), \App\Support\Money::short($bulletin['spent'])],
            ],
        ],
        [
            'color' => '#3B6D11', 'title' => __('cityhall.salaries'),
            'headline' => __('cityhall.every_citizen_earns', ['amount' => zeds($bulletin['salary'])]),
            'text' => $explain ? __('cityhall.salary_text') : null,
            'chips' => [
                ['green', __('cityhall.current_salary'), zeds($bulletin['salary'])],
                ['amber', __('cityhall.month_cost'), zeds($bulletin['cost'])],
                ['blue', __('cityhall.month_left'), zeds($bulletin['left'])],
            ],
        ],
        [
            'color' => '#A32D2D', 'title' => __('cityhall.where_money_goes') . ' · ' . \Illuminate\Support\Str::ucfirst($monthName),
            'headline' => __('cityhall.split_headline', $bulletin['split']),
            'chips' => array_map(
                fn ($part, $color) => [$color, __('cityhall.' . $part), $pct($bulletin['split'][$part]), __('cityhall.rule_share', ['pct' => $pct($rule[$part])]),
                    $bulletin['class_split'] ? __('cityhall.your_class', ['pct' => $pct($bulletin['class_split'][$part])]) : null],
                array_keys($rule), ['blue', 'red', 'green']
            ),
        ],
        [
            'color' => '#8a6508', 'title' => __('cityhall.wealth_inequality'),
            'headline' => __('cityhall.richest_fifth_has', ['share' => $pct($bulletin['wealth']['fifth'])]),
            'text' => $explain ? __('cityhall.wealth_text', ['half' => $pct($bulletin['wealth']['half'])]) : null,
            'chips' => [
                ['amber', __('cityhall.richest_fifth'), $pct($bulletin['wealth']['fifth']), __('cityhall.if_equal', ['pct' => $pct(20)])],
                ['purple', __('cityhall.poorest_half'), $pct($bulletin['wealth']['half']), __('cityhall.if_equal', ['pct' => $pct(50)])],
            ],
        ],
    ];
    if ($lastVote) {
        $slides[] = [
            'color' => '#5B3FB0', 'title' => __('referendums.last'),
            'headline' => $lastVote['title'],
            'chips' => [
                ['blue', __('cityhall.yes'), $pct($lastVote['yes_pct'])],
                ['amber', __('cityhall.no'), $pct($lastVote['no_pct'])],
            ],
            'text' => trans_choice('cityhall.votes', $lastVote['total']) . ' · ' . match ($lastVote['result']) {
                'yes' => __('cityhall.yes_won'), 'no' => __('cityhall.no_won'), 'tie' => __('referendums.tie') },
        ];
    }
    // checked on 2026-12-24: Eurostat ilc_mdes04 (EU, 2025: 29.2 % of people) and the
    // World Bank's Global Findex 2025 (56 % of adults could reliably get extra money in an emergency)
    $slides[] = [
        'color' => '#0F6E56', 'title' => __('cityhall.did_you_know'),
        'headline' => __('cityhall.fact_headline'),
        'text' => __('cityhall.fact_text'),
        'note' => __('cityhall.fact_sources'),
    ];
@endphp
<div class="bulletin" id="bulletinBox">
  <div class="bulletin-header">
    <span class="panel-title">
      <i class="ti ti-chart-bar" aria-hidden="true"></i>
      {{ __('cityhall.bulletin') }}
    </span>
    <div class="live-badge">
      <div class="live-dot-red"></div>
      <span class="live-txt">{{ __('cityhall.live') }}</span>
    </div>
  </div>

  <div class="bulletin-viewport">
    @foreach ($slides as $i => $slide)
      <div class="bslide{{ $i === 0 ? ' active' : '' }}" id="bslide-{{ $i }}">
        <div class="slide-eyebrow" style="color:{{ $slide['color'] }};">{{ $slide['title'] }}</div>
        <div class="slide-headline">{{ $slide['headline'] }}</div>
        @if (!empty($slide['text']))
          <div class="slide-body">{{ $slide['text'] }}</div>
        @endif
        @if (count($slide['chips'] ?? []) > 1)
          <div class="stat-row">
            @foreach ($slide['chips'] as $chip)
              <div class="stat-chip sc-{{ $chip[0] }}">
                <div class="stat-chip-lbl">{{ $chip[1] }}</div>
                <div class="stat-chip-val">{{ $chip[2] }}</div>
                @foreach (array_filter(array_slice($chip, 3)) as $sub)
                  <div class="stat-chip-sub">{{ $sub }}</div>
                @endforeach
              </div>
            @endforeach
          </div>
        @endif
        @if (!empty($slide['note']))
          <div class="slide-note">{{ $slide['note'] }}</div>
        @endif
      </div>
    @endforeach
  </div><!-- /bulletin-viewport -->

  <div class="progress-dots" id="bulletinDots">
    @foreach ($slides as $i => $slide)
      <button class="pdot{{ $i === 0 ? ' on' : '' }}" onclick="bulletinGoTo({{ $i }})" aria-label="{{ __('cityhall.slide', ['number' => $i + 1]) }}"></button>
    @endforeach
  </div>
</div><!-- /bulletin -->
