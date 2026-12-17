<?php
// layout_bawah.php -> Bagian bawah halaman (penutup div dan script)
$datatable = $datatable ?? false;
?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
<?php if ($datatable): ?>
    <script src="https://cdn.datatables.net/3.1.6/js/dataTables.min.js"></script>
    <script>
        new DataTable('#example', {
            columnDefs: [{ orderable: false, targets: -1 }] // kolom Aksi tidak bisa diurutkan
        });
    </script>
<?php endif; ?>

</body>
</html>