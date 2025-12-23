<?php
    include "../connect.php";
    $sqlSelect = mysqli_query($conn, "SELECT * FROM tbl_log ORDER BY log_id ASC");
    while($row = mysqli_fetch_assoc($sqlSelect)){ 
?>
    <tr>
        <td><?php echo $row['log_id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td>
			<?php
			    $originalDate = $row['in'];
			    $formattedDate = date("h:i A" . " - " . "F j, Y", strtotime($originalDate));
			    echo $formattedDate;
			?>		
        </td>
        <td>
			<?php
			    $originalDate = $row['out'];
			    $formattedDate = date("h:i A" . " - " . "F j, Y", strtotime($originalDate));
			    echo $formattedDate;
			?>		
        </td>
        <td>
			<?php
				$in_time = $row['in'];
				$out_time = $row['out'];

				// Convert time strings to DateTime objects
				$in_datetime = new DateTime($in_time);
				$out_datetime = new DateTime($out_time);

				// Calculate the difference
				$time_difference = $out_datetime->diff($in_datetime);

				// Extract the difference in hours and minutes
				$total_hours = $time_difference->h + ($time_difference->days * 24); // Total hours
				$total_minutes = $time_difference->i; // Total minutes

				echo "<b>" . $total_hours . "</b>H & <b>" . $total_minutes . "</b>M";
			?>		
        </td>
        
    </tr>
<?php };?>
<script type="text/javascript">
	$('#table-id').DataTable({
          "paging": true,
          "lengthChange": true,
          "searching": true,
          "ordering": true,
          "info": true,
          "autoWidth": false,
          "responsive": true
          // "dom": 'Bfrtip',
          // "buttons": ["csv", "excel", "pdf", "print"]
        });
</script>