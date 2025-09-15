<div>
    <p>Apakah Anda yakin ingin melakukan checkout untuk <strong>{{ $record->guru->nama }}</strong> pada tanggal <strong>{{ \Carbon\Carbon::parse($record->tanggal)->format('d/m/Y') }}</strong>?</p>
    <p>Waktu sekarang: <strong>{{ $currentTime }}</strong></p>
    <p>Jam keluar akan diatur otomatis ke waktu sekarang.</p>
</div>
