<link rel="stylesheet" type="text/css" href="{{ asset('css/stage.css') }}">
<div class="container">
    <h1>{{ $turnamen->nama_turnamen }}</h1>
    <h2>{{ $turnamen->jenisTurnamen->nama_jenis_turnamen }}</h2>
    <h3 class="h3-title">{{ date('d-m-Y', strtotime($turnamen->tanggal_mulai)) }} -
        {{ date('d-m-Y', strtotime($turnamen->tanggal_selesai)) }}</h3>
    <div class="tournament-bracket tournament-bracket--rounded">
        @if ($turnamen->is_round32 == 1)
            <div class="tournament-bracket__round tournament-bracket__round--quarterfinals">
                <h3 class="tournament-bracket__round-title">BIG 32</h3>
                <ul class="tournament-bracket__list">
                    @foreach ($turnamen->pertandingan->where('round', 'ROUND32') as $t)
                        <li class="tournament-bracket__item">
                            <div class="tournament-bracket__match" tabindex="0">
                                <table class="tournament-bracket__table">
                                    <caption class="tournament-bracket__caption">
                                        <time>{{ date('d F Y', strtotime($t->tanggal)) }}</time>
                                    </caption>
                                    <thead class="sr-only">
                                        <tr>
                                            <th>TEAM</th>
                                            <th>Score</th>
                                        </tr>
                                    </thead>
                                    <tbody class="tournament-bracket__content">
                                        <tr class="tournament-bracket__team">
                                            <td class="tournament-bracket__country">
                                                <abbr class="tournament-bracket__code"
                                                    title="">{{ $t->tuanRumah->nama_tim }}</abbr>
                                                {{-- <span class="tournament-bracket__flag flag-icon flag-icon-ca"
                                            aria-label="Flag"></span> --}}
                                            </td>
                                            <td class="tournament-bracket__score">
                                                <span
                                                    class="{{ $t->skor_tuan_rumah > $t->skor_tamu ? 'bg-warning' : 'bg-light' }}">{{ $t->skor_tuan_rumah }}</span>
                                                @if ($t->tuanRumah->logo != 'default.png')
                                                    <img src="{{ asset('storage/' . $t->tuanRumah->logo) }}"
                                                        height="30" width="40" style="margin-right: 10px;">
                                                @else
                                                    <img src="{{ asset('images/mlogo1.png') }}" height="30"
                                                        width="40" style="margin-right: 10px;">
                                                @endif
                                            </td>
                                        </tr>
                                        <tr class="tournament-bracket__team">
                                            <td class="tournament-bracket__country">
                                                <abbr class="tournament-bracket__code"
                                                    title="">{{ $t->timTamu->nama_tim }}</abbr>
                                                {{-- <span class="tournament-bracket__flag flag-icon flag-icon-kz"
                                            aria-label="Flag"></span> --}}
                                            </td>
                                            <td class="tournament-bracket__score">
                                                <span
                                                    class="{{ $t->skor_tamu > $t->skor_tamu ? 'bg-warning' : 'bg-light' }}">{{ $t->skor_tamu }}</span>
                                                @if ($t->timTamu->logo != 'default.png')
                                                    <img src="{{ asset('storage/' . $t->timTamu->logo) }}"
                                                        height="30" width="40" style="margin-right: 10px;">
                                                @else
                                                    <img src="{{ asset('images/mlogo1.png') }}" height="30"
                                                        width="40" style="margin-right: 10px;">
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if ($turnamen->is_round16 == 1)
            <div class="tournament-bracket__round tournament-bracket__round--quarterfinals">
                <h3 class="tournament-bracket__round-title">BIG 16</h3>
                <ul class="tournament-bracket__list">
                    @foreach ($turnamen->pertandingan->where('round', 'ROUND16') as $t)
                        <li class="tournament-bracket__item">
                            <div class="tournament-bracket__match" tabindex="0">
                                <table class="tournament-bracket__table">
                                    <caption class="tournament-bracket__caption">
                                        <time>{{ date('d F Y', strtotime($t->tanggal)) }}</time>
                                    </caption>
                                    <thead class="sr-only">
                                        <tr>
                                            <th>TEAM</th>
                                            <th>Score</th>
                                        </tr>
                                    </thead>
                                    <tbody class="tournament-bracket__content">
                                        <tr class="tournament-bracket__team tournament-bracket__team--winner">
                                            <td class="tournament-bracket__country">
                                                <abbr class="tournament-bracket__code"
                                                    title="">{{ $t->tuanRumah->nama_tim }}</abbr>
                                                {{-- <span class="tournament-bracket__flag flag-icon flag-icon-ca"
                                            aria-label="Flag"></span> --}}
                                            </td>
                                            <td class="tournament-bracket__score">
                                                <span
                                                    class="{{ $t->skor_tuan_rumah > $t->skor_tamu ? 'bg-warning' : 'bg-light' }}">{{ $t->skor_tuan_rumah }}</span>
                                                @if ($t->tuanRumah->logo != 'default.png')
                                                    <img src="{{ asset('storage/' . $t->tuanRumah->logo) }}"
                                                        height="30" width="40" style="margin-right: 10px;">
                                                @else
                                                    <img src="{{ asset('images/mlogo1.png') }}" height="30"
                                                        width="30" style="margin-right: 10px;">
                                                @endif
                                            </td>
                                        </tr>
                                        <tr class="tournament-bracket__team">
                                            <td class="tournament-bracket__country">
                                                <abbr class="tournament-bracket__code"
                                                    title="">{{ $t->timTamu->nama_tim }}</abbr>
                                                {{-- <span class="tournament-bracket__flag flag-icon flag-icon-kz"
                                            aria-label="Flag"></span> --}}
                                            </td>
                                            <td class="tournament-bracket__score">
                                                <span
                                                    class="{{ $t->skor_tamu > $t->skor_tamu ? 'bg-warning' : 'bg-light' }}">{{ $t->skor_tamu }}</span>
                                                @if ($t->timTamu->logo != 'default.png')
                                                    <img src="{{ asset('storage/' . $t->timTamu->logo) }}"
                                                        height="30" width="40" style="margin-right: 10px;">
                                                @else
                                                    <img src="{{ asset('images/mlogo1.png/') }}" height="30"
                                                        width="30" style="margin-right: 10px;">
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
        @if ($turnamen->is_round8 == 1)
            <div class="tournament-bracket__round tournament-bracket__round--quarterfinals">
                <h3 class="tournament-bracket__round-title">Quarterfinals</h3>
                <ul class="tournament-bracket__list">
                    @foreach ($turnamen->pertandingan->where('round', 'ROUND8') as $t)
                        <li class="tournament-bracket__item">
                            <div class="tournament-bracket__match" tabindex="0">
                                <table class="tournament-bracket__table">
                                    <caption class="tournament-bracket__caption">
                                        <time>{{ date('d F Y', strtotime($t->tanggal)) }}</time>
                                    </caption>
                                    <thead class="sr-only">
                                        <tr>
                                            <th>TEAM</th>
                                            <th>Score</th>
                                        </tr>
                                    </thead>
                                    <tbody class="tournament-bracket__content">
                                        <tr class="tournament-bracket__team tournament-bracket__team--winner">
                                            <td class="tournament-bracket__country">
                                                <abbr class="tournament-bracket__code"
                                                    title="">{{ $t->tuanRumah->nama_tim }}</abbr>
                                                {{-- <span class="tournament-bracket__flag flag-icon flag-icon-ca"
                                            aria-label="Flag"></span> --}}
                                            </td>
                                            <td class="tournament-bracket__score">
                                                <span
                                                    class="{{ $t->skor_tuan_rumah > $t->skor_tamu ? 'bg-warning' : 'bg-light' }}">{{ $t->skor_tuan_rumah }}</span>
                                                @if ($t->tuanRumah->logo != 'default.png')
                                                    <img src="{{ asset('storage/' . $t->tuanRumah->logo) }}"
                                                        height="30" width="40" style="margin-right: 10px;">
                                                @else
                                                    <img src="{{ asset('images/mlogo1.png/') }}" height="30"
                                                        width="40" style="margin-right: 10px;">
                                                @endif
                                            </td>
                                        </tr>
                                        <tr class="tournament-bracket__team">
                                            <td class="tournament-bracket__country">
                                                <abbr class="tournament-bracket__code"
                                                    title="">{{ $t->timTamu->nama_tim }}</abbr>
                                                {{-- <span class="tournament-bracket__flag flag-icon flag-icon-kz"
                                            aria-label="Flag"></span> --}}
                                            </td>
                                            <td class="tournament-bracket__score">
                                                <span
                                                    class="{{ $t->skor_tamu > $t->skor_tamu ? 'bg-warning' : 'bg-light' }}">{{ $t->skor_tamu }}</span>
                                                @if ($t->timTamu->logo != 'default.png')
                                                    <img src="{{ asset('storage/' . $t->timTamu->logo) }}"
                                                        height="30" width="40" style="margin-right: 10px;">
                                                @else
                                                    <img src="{{ asset('images/mlogo1.png/') }}" height="30"
                                                        width="40" style="margin-right: 10px;">
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="tournament-bracket__round tournament-bracket__round--semifinals">
            <h3 class="tournament-bracket__round-title">Semifinals</h3>
            <ul class="tournament-bracket__list">
                @foreach ($turnamen->pertandingan->where('round', 'SEMI-FINAL') as $t)
                    <li class="tournament-bracket__item">
                        <div class="tournament-bracket__match" tabindex="0">
                            <table class="tournament-bracket__table">
                                <caption class="tournament-bracket__caption">
                                    <time>{{ date('d F Y', strtotime($t->tanggal)) }}</time>
                                </caption>
                                <thead class="sr-only">
                                    <tr>
                                        <th>TEAM</th>
                                        <th>Score</th>
                                    </tr>
                                </thead>
                                <tbody class="tournament-bracket__content">
                                    <tr class="tournament-bracket__team">
                                        <td class="tournament-bracket__country">
                                            <abbr class="tournament-bracket__code"
                                                title="">{{ $t->tuanRumah->nama_tim }}</abbr>
                                            {{-- <span class="tournament-bracket__flag flag-icon flag-icon-ca"
                                        aria-label="Flag"></span> --}}
                                        </td>
                                        <td class="tournament-bracket__score">
                                            <span
                                                class="{{ $t->skor_tuan_rumah > $t->skor_tamu ? 'bg-warning' : 'bg-light' }}">{{ $t->skor_tuan_rumah }}</span>
                                            <img src="{{ asset('storage/' . $t->tuanRumah->logo) }}" height="30"
                                                width="40" style="margin-right: 10px;">
                                        </td>
                                    </tr>
                                    <tr class="tournament-bracket__team">
                                        <td class="tournament-bracket__country">
                                            <abbr class="tournament-bracket__code"
                                                title="">{{ $t->timTamu->nama_tim }}</abbr>
                                            {{-- <span class="tournament-bracket__flag flag-icon flag-icon-kz"
                                        aria-label="Flag"></span> --}}
                                        </td>
                                        <td class="tournament-bracket__score">
                                            <span
                                                class="{{ $t->skor_tamu > $t->skor_tamu ? 'bg-warning' : 'bg-light' }}">{{ $t->skor_tamu }}</span>
                                            <img src="{{ asset('storage/' . $t->timTamu->logo) }}" height="30"
                                                width="40" style="margin-right: 10px;">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
        @if ($turnamen->bronze_match == 1)
            <div class="tournament-bracket__round tournament-bracket__round--bronze">
                <h3 class="tournament-bracket__round-title">Bronze medal game</h3>
                <ul class="tournament-bracket__list">
                    @foreach ($turnamen->pertandingan->where('round', 'BRONZE-MATCH') as $t)
                        <li class="tournament-bracket__item">
                            <div class="tournament-bracket__match" tabindex="0">
                                <table class="tournament-bracket__table">
                                    <caption class="tournament-bracket__caption">
                                        <time>{{ date('d F Y', strtotime($t->tanggal)) }}</time>
                                    </caption>
                                    <thead class="sr-only">
                                        <tr>
                                            <th>TEAM</th>
                                            <th>Score</th>
                                        </tr>
                                    </thead>
                                    <tbody class="tournament-bracket__content">
                                        <tr class="tournament-bracket__team tournament-bracket__team--winner">
                                            <td class="tournament-bracket__country">
                                                <abbr class="tournament-bracket__code"
                                                    title="">{{ $t->tuanRumah->nama_tim }}</abbr>
                                                {{-- <span class="tournament-bracket__flag flag-icon flag-icon-ca"
                                            aria-label="Flag"></span> --}}
                                            </td>
                                            <td class="tournament-bracket__score">
                                                <span
                                                    class="{{ $t->skor_tuan_rumah > $t->skor_tamu ? 'bg-warning' : 'bg-light' }}">{{ $t->skor_tuan_rumah }}</span>
                                                @if ($t->tuanRumah->logo != 'default.png')
                                                    <img src="{{ asset('storage/' . $t->tuanRumah->logo) }}"
                                                        height="30" width="40" style="margin-right: 10px;">
                                                @else
                                                    <img src="{{ asset('images/mlogo1.png/') }}" height="30"
                                                        width="40" style="margin-right: 10px;">
                                                @endif
                                            </td>
                                        </tr>
                                        <tr class="tournament-bracket__team">
                                            <td class="tournament-bracket__country">
                                                <abbr class="tournament-bracket__code"
                                                    title="">{{ $t->timTamu->nama_tim }}</abbr>
                                                {{-- <span class="tournament-bracket__flag flag-icon flag-icon-kz"
                                            aria-label="Flag"></span> --}}
                                            </td>
                                            <td class="tournament-bracket__score">
                                                <span
                                                    class="{{ $t->skor_tamu > $t->skor_tamu ? 'bg-warning' : 'bg-light' }}">{{ $t->skor_tamu }}</span>
                                                @if ($t->timTamu->logo != 'default.png')
                                                    <img src="{{ asset('storage/' . $t->timTamu->logo) }}"
                                                        height="30" width="40" style="margin-right: 10px;">
                                                @else
                                                    <img src="{{ asset('images/mlogo1.png/') }}" height="30"
                                                        width="40" style="margin-right: 10px;">
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="tournament-bracket__round tournament-bracket__round--gold">
            <h3 class="tournament-bracket__round-title">Gold medal game</h3>
            <ul class="tournament-bracket__list">
                @foreach ($turnamen->pertandingan->where('round', 'FINAL') as $t)
                    <li class="tournament-bracket__item">
                        <div class="tournament-bracket__match" tabindex="0">
                            <table class="tournament-bracket__table">
                                <caption class="tournament-bracket__caption">
                                    <time>{{ date('d F Y', strtotime($t->tanggal)) }}</time>
                                </caption>
                                <thead class="sr-only">
                                    <tr>
                                        <th>TEAM</th>
                                        <th>Score</th>
                                    </tr>
                                </thead>
                                <tbody class="tournament-bracket__content">
                                    <tr class="tournament-bracket__team">
                                        <td class="tournament-bracket__country">
                                            <abbr class="tournament-bracket__code"
                                                title="">{{ $t->tuanRumah->nama_tim }}</abbr>
                                            {{-- <span class="tournament-bracket__flag flag-icon flag-icon-ca"
                                        aria-label="Flag"></span> --}}
                                        </td>
                                        <td class="tournament-bracket__score">
                                            <span
                                                class="{{ $t->skor_tuan_rumah > $t->skor_tamu ? 'bg-warning' : 'bg-light' }}">{{ $t->skor_tuan_rumah }}</span>
                                            @if ($t->tuanRumah->logo)
                                                <img src="{{ asset('storage/' . $t->tuanRumah->logo) }}"
                                                    height="30" width="40" style="margin-right: 10px;">
                                            @else
                                                <img src="{{ asset('images/mlogo1.png/') }}" height="30"
                                                    width="30" style="margin-right: 10px;">
                                            @endif
                                        </td>
                                    </tr>
                                    <tr class="tournament-bracket__team">
                                        <td class="tournament-bracket__country">
                                            <abbr class="tournament-bracket__code"
                                                title="">{{ $t->timTamu->nama_tim }}</abbr>
                                            {{-- <span class="tournament-bracket__flag flag-icon flag-icon-kz"
                                        aria-label="Flag"></span> --}}
                                        </td>
                                        <td class="tournament-bracket__score">
                                            <span
                                                class="{{ $t->skor_tamu > $t->skor_tamu ? 'bg-warning' : 'bg-light' }}">{{ $t->skor_tamu }}</span>
                                            @if ($t->timTamu->logo)
                                                <img src="{{ asset('storage/' . $t->timTamu->logo) }}" height="30"
                                                    width="40" style="margin-right: 10px;">
                                            @else
                                                <img src="{{ asset('images/mlogo1.png/') }}" height="30"
                                                    width="40" style="margin-right: 10px;">
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
