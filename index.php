<?php
$page_title = 'LibraryLin';
include 'partials/header.php';
?>

  <!-- HERO -->
  <section class="max-w-5xl mx-auto px-6 pt-20 pb-16 grid md:grid-cols-2 gap-12 items-center">
    <div>
      <p class="mono text-xs tracking-widest uppercase mb-4" style="color: var(--accent-2);">
        // reverse engineering toolkit — linux
      </p>
      <h1 class="text-4xl md:text-5xl font-semibold leading-tight mb-6 glow-text">
        Encontre. Congele.<br>
        Modifique a memória<br>
        do seu jogo.
      </h1>
      <p class="text-base mb-8" style="color: var(--text-dim);">
        LibraryLin é um scanner e editor de memória para Linux, pensado pra
        quem já usou Cheat Engine e sentiu falta de algo parecido fora do Windows.
      </p>
      <div class="flex gap-4 mono text-sm">
        <a href="download.php" class="px-5 py-3 rounded font-medium"
           style="background: var(--accent); color: var(--bg);">
          ./download
        </a>
        <a href="how-to-use.php" class="px-5 py-3 rounded border"
           style="border-color: var(--border); color: var(--text);">
          man libraryLin
        </a>
      </div>
    </div>

    <!-- TERMINAL MOCKUP -->
    <div class="term overflow-hidden">
      <div class="flex items-center gap-2 px-4 py-3 border-b" style="border-color: var(--border);">
        <span class="term-dot" style="background:#ff5f57;"></span>
        <span class="term-dot" style="background:#febc2e;"></span>
        <span class="term-dot" style="background:#28c840;"></span>
        <span class="mono text-xs ml-3" style="color: var(--text-dim);">libraryLin — scan</span>
      </div>
      <div class="p-5 mono text-sm space-y-1">
        <p style="color: var(--text-dim);">$ scan --value 100 --type int32</p>
        <p style="color: var(--accent-2);">[+] 3 regiões varridas, 214 resultados</p>
        <p class="mt-3" style="color: var(--text-dim);">$ next --changed decreased</p>
        <div class="mt-2 space-y-1">
          <p class="row-hit px-2 py-1 rounded">0x7f3a1c00b210   →   97</p>
          <p class="px-2 py-1 rounded">0x7f3a1c00e488   →   100</p>
          <p class="row-hit px-2 py-1 rounded">0x7f3a1c0114f0   →   88</p>
        </div>
        <p class="mt-3" style="color: var(--text-dim);">$ freeze 0x7f3a1c00b210<span class="caret"></span></p>
      </div>
    </div>
  </section>

  <!-- FEATURES -->
  <section class="max-w-5xl mx-auto px-6 py-16 border-t" style="border-color: var(--border);">
    <div class="grid md:grid-cols-3 gap-6">
      <div class="card rounded-lg p-6">
        <p class="mono text-xs mb-2" style="color: var(--accent);">scan</p>
        <p class="text-sm" style="color: var(--text-dim);">
          Busca valores exatos, alterados, aumentados ou diminuídos direto na memória do processo.
        </p>
      </div>
      <div class="card rounded-lg p-6">
        <p class="mono text-xs mb-2" style="color: var(--accent);">pointer</p>
        <p class="text-sm" style="color: var(--text-dim);">
          Resolve endereços a partir de offsets do módulo, estáveis entre reinicializações do jogo.
        </p>
      </div>
      <div class="card rounded-lg p-6">
        <p class="mono text-xs mb-2" style="color: var(--accent);">edit</p>
        <p class="text-sm" style="color: var(--text-dim);">
          Congela, escreve e monitora valores em tempo real, sem sair do terminal ou da interface.
        </p>
      </div>
    </div>
  </section>

<?php include 'partials/footer.php'; ?>
