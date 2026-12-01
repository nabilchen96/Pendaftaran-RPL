<div class="table-wrap">
    <table>
        <thead><tr><th scope="col">Mata kuliah</th><th scope="col">SKS diakui</th><th scope="col">Nilai</th><th scope="col">Catatan</th></tr></thead>
        <tbody>
            @foreach ($application->assessment['courses'] as $code => $result)
                <tr><th scope="row">{{ $courses[$code]['name'] ?? $code }}</th><td>{{ $result['credits'] }}</td><td>{{ $result['grade'] ?? '—' }}</td><td>{{ $result['note'] }}</td></tr>
            @endforeach
        </tbody>
    </table>
</div>
