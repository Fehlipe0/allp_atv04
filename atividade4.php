<?php
// ─── Dados: Equipamentos ─────────────────────────────────────────────────────
$equipamentos = [
    "Monitor",
    "Teclado",
    "Mouse",
    "Impressora",
    "CPU",
    "Projetor",
    "Notebook",
    "Tablet",
    "Webcam",
    "Headset",
];

// ─── Dados: Alunos e Notas ───────────────────────────────────────────────────
$alunos = [
    "Ayron"    => 8.5,
    "Filipe"   => 7.2,
    "Beatriz"  => 9.1,
    "Vitor"    => 6.8,
    "Vanessa"  => 9.7,
    "Kauan"    => 5.4,
    "Kimberli" => 8.0,
];

        <?php
        // ── FOR: itera de 0 a 4 (5 campos ao total) ─────────────────────────
        for ($i = 0; $i < 5; $i++):
            $id = "campo_" . ($i + 1);
        ?>
          <div class="input-group">
            <label for="<?= $id ?>"><?= $labels[$i] ?></label>
            <input
              type="text"
              id="<?= $id ?>"
              name="<?= $id ?>"
              placeholder="Digite aqui..."
              value="<?= isset($_POST[$id]) ? htmlspecialchars($_POST[$id]) : '' ?>"
            />
          </div>
        <?php endfor; ?>

      </div>
    </form>
  </div>
</section>


<section class="section">
  <div class="section-header">
    <span class="badge">Etapa 2</span>
    <h2>Equipamentos de Informática</h2>
    <span class="loop-tag">foreach</span>
  </div>
  <div class="section-body">
    <ul class="equip-list">

      <?php
      // ── FOREACH: percorre cada item do array $equipamentos ────────────────
      $num = 1;
      foreach ($equipamentos as $item):
      ?>
        <li>
          <span class="equip-num"><?= str_pad($num, 2, '0', STR_PAD_LEFT) ?></span>
          <?= htmlspecialchars($item) ?>
        </li>
      <?php
        $num++;
      endforeach;
      ?>

    </ul>
  </div>
</section>


<section class="section">
  <div class="section-header">
    <span class="badge">Etapa 3</span>
    <h2>Alunos &amp; Notas</h2>
    <span class="loop-tag">foreach</span>
  </div>

  <table class="students-table">
    <thead>
      <tr>
        <th>#</th>
        <th>Aluno</th>
        <th>Nota</th>
        <th>Situação</th>
      </tr>
    </thead>
    <tbody>

      <?php
      // ── FOREACH: percorre $alunos com chave (nome) => valor (nota) ────────
      $pos = 1;
      foreach ($alunos as $nome => $nota):
          if ($nota >= 7.0) {
              $cls = "nota-ok";
              $sit = "Aprovado";
          } elseif ($nota >= 5.0) {
              $cls = "nota-warn";
              $sit = "Recuperação";
          } else {
              $cls = "nota-danger";
              $sit = "Reprovado";
          }
      ?>
        <tr>
          <td style="color:var(--muted);font-size:.78rem;">
            <?= str_pad($pos, 2, '0', STR_PAD_LEFT) ?>
          </td>
          <td><span class="student-name"><?= htmlspecialchars($nome) ?></span></td>
          <td><?= number_format($nota, 1) ?></td>
          <td>
            <span class="nota-badge <?= $cls ?>">
              <span class="nota-dot"></span>
              <?= $sit ?>
            </span>
          </td>
        </tr>
      <?php
        $pos++;
      endforeach;
      ?>

    </tbody>
  </table>
</section>


<footer>
  <?= date('Y') ?> &mdash; PHP <?= phpversion() ?>
</footer>

</body>
</html>
