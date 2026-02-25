<!-- MODAL RESET AUDIT TRAIL -->
<div class="modal fade" id="add_modal_audit_trail" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header modal-header-danger">
				<h5 class="modal-title" id="myModalLabel">Reset Admin Log</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<h5 class="text-danger">Anda akan menghapus seluruh data Admin Log / History. </h5>
				<p>Disarankan untuk <u><a href="../function/admin/audit-trail/getAuditTrailPDF.php" class="text-primary">Download Backup</a></u> terlebih dahulu sebelum melanjutkan.</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-danger" onclick="ResetAuditTrail()">Reset</button>
			</div>
		</div>
	</div>
</div>