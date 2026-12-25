{{-- Tabel perbandingan sebelum/sesudah untuk satu aktivitas. --}}
@php($hasOld = collect($rows)->contains(fn ($r) => $r['hasOld']))
<div class="rk-diff">
    @if (empty($rows))
        <p class="rk-diff-empty">{{ __('Tidak ada atribut yang dicatat untuk aktivitas ini.') }}</p>
    @else
        <div class="rk-diff-scroll">
            <table class="rk-diff-table">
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
                                <span class="rk-diff-attr">{{ $row['attribute'] }}</span>
                                @if ($row['locale'])
                                    <span class="rk-diff-locale">{{ $row['locale'] }}</span>
                                @endif
                            </th>
                            @if ($hasOld)
                                <td class="rk-diff-old"><pre>{{ $row['old'] }}</pre></td>
                            @endif
                            <td class="rk-diff-new"><pre>{{ $row['new'] }}</pre></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
