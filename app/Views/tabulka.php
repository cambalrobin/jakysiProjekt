<?= $this->extend("layout/template"); ?> 

<?= $this->section("content") ?>
<div class="text-center">
    <h1>tabulka</h1>
    <table class="table table-striped table-bordered table-primary mt-3" style="max-width: 1200px; margin: auto;">
    <thead class="table-primary">
      <tr>
        <th>Datum:</th>
        <th>Domácí:</th>
        <th>Hosté:</th>
        <th>Výsledek:</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>30.08.2025</td>
        <td><span class="fi fi-cz"></span> Slovácko</td>
        <td><span class="fi fi-cz"></span> Jablonec</td>
        <td>0:2</td>
      </tr>
      <tr>
        <td>27.08.2025</td>
        <td><span class="fi fi-cz"></span> Hodonín</td>
        <td><span class="fi fi-cz"></span> Slovácko</td>
        <td>0:2</td>
      </tr>
      <tr>
        <td>24.08.2025</td>
        <td><span class="fi fi-cz"></span> Baník Ostrava</td>
        <td><span class="fi fi-cz"></span> Slovácko</td>
        <td>2:0</td>
      </tr>
      <tr>
        <td>16.08.2025</td>
        <td><span class="fi fi-cz"></span> Slovácko</td>
        <td><span class="fi fi-cz"></span> Teplice</td>
        <td>2:1</td>
      </tr>
      <tr>
        <td>09.08.2025</td>
        <td><span class="fi fi-cz"></span> Viktoria Plzeň</td>
        <td><span class="fi fi-cz"></span> Slovácko</td>
        <td>1:1</td>
      </tr>
      <tr>
        <td>03.08.2025</td>
        <td><span class="fi fi-cz"></span> Slovácko</td>
        <td><span class="fi fi-cz"></span> Slavia Praha</td>
        <td>0:1</td>
      </tr>
      <tr>
        <td>26.07.2025</td>
        <td><span class="fi fi-cz"></span> Zlín</td>
        <td><span class="fi fi-cz"></span> Slovácko</td>
        <td>1:1</td>
      </tr>
    </tbody>
  </table>
</div>
<?= $this->endSection(); ?>