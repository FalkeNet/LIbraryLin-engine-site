<?php
$page_title = 'Download';
include 'partials/header.php';
?>

  <section class="max-w-5xl mx-auto px-6 py-20">
    <p class="mono text-xs tracking-widest uppercase mb-3" style="color: var(--accent-2);">// download</p>
    <h1 class="text-3xl font-semibold mb-4">Baixar LibraryLin</h1>
    <p class="text-sm mb-10" style="color: var(--text-dim);">
      Binário standalone para Linux x86_64. Não precisa de Python instalado.
    </p>

    <!-- CARD PRINCIPAL DE DOWNLOAD -->
    <div class="term p-8 mb-12">
      <div class="flex items-center justify-between flex-wrap gap-4 mb-6">
        <div>
          <p class="mono text-sm mb-1" style="color: var(--text);">libraryLin</p>
          <p class="mono text-xs" style="color: var(--text-dim);">v0.1.0 · linux-x86_64 · ELF</p>
        </div>
        <!-- TODO: trocar href pelo link real do binário (ex: release do GitHub) -->
        <a href="utils/files/dist/libraryLin" download
           class="mono text-sm px-6 py-3 rounded font-medium"
           style="background: var(--accent); color: var(--bg);">
          ⬇ baixar binário
        </a>
      </div>

      <div class="pt-6 border-t" style="border-color: var(--border);">
        <label class="mono text-xs uppercase tracking-widest block mb-3" style="color: var(--text-dim);">
          idioma do app
        </label>
        <div class="flex items-center gap-3 flex-wrap">
          <select id="langSelect" class="mono text-sm px-3 py-2 rounded"
                  style="background: var(--bg); border: 1px solid var(--border); color: var(--text);">
            <option value="pt-br">Português (BR)</option>
            <option value="en">English</option>
            <option value="de">Deutsch</option>
          </select>
          <a id="configDownloadLink" href="download-config.php?lang=pt-br" download="config.json"
             class="mono text-sm px-4 py-2 rounded"
             style="border: 1px solid var(--border); color: var(--accent-2);">
            ⬇ baixar config.json
          </a>
        </div>
        <p class="mono text-xs mt-3" style="color: var(--text-dim);">
          coloca o <span style="color: var(--accent-2);">config.json</span> na mesma pasta do executável
          antes de abrir — o app lê ele e abre no idioma escolhido.
        </p>
      </div>
    </div>

    <script>
      const langSelect = document.getElementById('langSelect');
      const configLink = document.getElementById('configDownloadLink');
      langSelect.addEventListener('change', () => {
        configLink.href = 'download-config.php?lang=' + langSelect.value;
      });
    </script>

    <!-- REQUISITOS -->
    <h2 class="mono text-sm uppercase tracking-widest mb-4" style="color: var(--accent-2);">requisitos</h2>
    <div class="term p-6 mb-12 mono text-sm space-y-2">
      <p><span style="color: var(--accent);">$</span> distro: qualquer Linux x86_64 recente (kernel 5.x+)</p>
      <p><span style="color: var(--accent);">$</span> permissão: root ou capability <span style="color: var(--accent-2);">cap_sys_ptrace</span></p>
    </div>

    <!-- COMO RODAR -->
    <h2 class="mono text-sm uppercase tracking-widest mb-4" style="color: var(--accent-2);">rodando</h2>
    <div class="term p-6 mono text-sm space-y-1">
      <p style="color: var(--text-dim);"># dá permissão de execução</p>
      <p>chmod +x libraryLin</p>
      <p class="mt-3" style="color: var(--text-dim);"># roda como root (necessário pra acessar memória de outros processos)</p>
      <p>sudo ./libraryLin</p>
    </div>

    <p class="mono text-xs mt-8" style="color: var(--text-dim);">
      Precisa de ajuda pra usar? <a href="how-to-use.php" class="underline" style="color: var(--accent-2);">veja o guia de uso</a>.
    </p>
  </section>

<?php include 'partials/footer.php'; ?>
