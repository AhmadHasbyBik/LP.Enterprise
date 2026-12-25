{{-- Tabel perbandingan sebelum/sesudah untuk satu aktivitas. --}}
@php($hasOld = collect($rows)->contains(fn ($r) => $r['hasOld']))
<div class="saka-diff">
    @if (empty($rows))
        <p class="saka-diff-empty">{{ __('Tidak ada atribut yang dicatat untuk aktivitas ini.') }}</p>
    @else
        <div class="saka-diff-scroll">
            <table class="saka-diff-table">
                <thead>
                    <tr>
                        <th scope="col">{{ __('Atribut') }}</th>
                        @if ($hasOld)
                            <th scope="col">{{ __('Sebelum') }}</th>
                        @endif
                        <th scope="col">{{ $hasOld ? __('Sesudah') : __('Nilai') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr @class(['is-changed' => $row['changed'] && $hasOld])>
                            <th scope="row">
                                <span class="saka-diff-attr">{{ $row['attribute'] }}</span>
                                @if ($row['locale'])
                                    <span class="saka-diff-locale">{{ $row['locale'] }}</span>
                                @endif
                            </th>
                            @if ($hasOld)
                                <td class="saka-diff-old"><pre>{{ $row['old'] }}</pre></td>
                            @endif
                            <td class="saka-diff-new"><pre>{{ $row['new'] }}</pre></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
