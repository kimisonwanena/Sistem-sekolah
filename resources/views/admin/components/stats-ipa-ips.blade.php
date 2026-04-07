<div class="row g-3">
    <div class="col-md-6">
        <div class="card shadow h-100 text-center bg-gradient-ipa">
            <div class="card-body py-4">
                <i class="fas fa-flask fa-3x text-white mb-3 opacity-75"></i>
                <h3 class="text-white fw-bold mb-1">{{ $jadwalIPA ?? 0 }}</h3>
                <p class="text-white-50 mb-0">Jadwal IPA</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow h-100 text-center bg-gradient-ips">
            <div class="card-body py-4">
                <i class="fas fa-globe fa-3x text-white mb-3 opacity-75"></i>
                <h3 class="text-white fw-bold mb-1">{{ $jadwalIPS ?? 0 }}</h3>
                <p class="text-white-50 mb-0">Jadwal IPS</p>
            </div>
        </div>
    </div>
</div>

<style>
.bg-gradient-ipa { background: linear-gradient(135deg, #FF6B6B, #4ECDC4); }
.bg-gradient-ips { background: linear-gradient(135deg, #45B7D1, #96CEB4); }
</style>
