<?php
// Halaman pengaturan teks bot. Saat ini masih disiapkan untuk integrasi penuh.
?>
<div class="sl-pagebody">
  <div class="alert alert-warning mg-b-20">
    <i class="fa fa-info-circle mr-2"></i>
    Modul pengaturan teks sedang disiapkan. Field di bawah dapat dipakai sebagai acuan template balasan bot.
  </div>

  <div class="row row-sm">
    <div class="col-xl-7">
      <div class="card bd-primary">
        <div class="card-header bg-primary tx-white"><i class="fa fa-comments mr-2"></i> Template Pesan Bot</div>
        <div class="card-body">
          <form method="post" action="">
            <?php
            $textFields = [
                'Text Welcome REG', 'Text Welcome UNREG', 'Text Cek Saldo',
                'Text Deposit', 'Text Voucher', 'Text On Register', 'Text Off Register'
            ];
            foreach ($textFields as $i => $label) {
                $fieldId = $i === 0 ? 'textnya' : 'textnya' . ($i + 1);
                echo '<div class="row mg-t-8">';
                echo '<label class="col-sm-4 form-control-label" for="' . $fieldId . '">' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</label>';
                echo '<div class="col-lg"><textarea id="' . $fieldId . '" name="text_' . ($i + 1) . '" rows="2" class="form-control" placeholder="Maksimal 4200 karakter"></textarea></div>';
                echo '</div>';
            }
            ?>
            <div class="row mg-t-16">
              <div class="col-lg">
                <button type="button" class="btn btn-primary" disabled><i class="fa fa-save mr-2"></i> Simpan Template</button>
                <span class="mg-l-10" style="color:var(--mk-dim);font-size:12px;">Tombol aktif setelah integrasi tersedia.</span>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-xl-5">
      <div class="card">
        <div class="card-header"><i class="fa fa-lightbulb-o mr-2"></i> Panduan Singkat</div>
        <div class="card-body" style="font-size:13px;">
          <ul class="mg-b-0">
            <li class="mg-b-8">Gunakan bahasa yang singkat dan jelas agar mudah dibaca di Telegram.</li>
            <li class="mg-b-8">Sertakan identitas voucher atau nominal saldo bila diperlukan.</li>
            <li>Hindari membagikan data sensitif seperti token bot di dalam pesan.</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>
