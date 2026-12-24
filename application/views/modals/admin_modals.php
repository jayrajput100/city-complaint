<div class="modal fade" id="mdlAddNewModule" tabindex="-1" role="dialog" aria-labelledby="mdlAddNewModuleLabel"
	aria-hidden="true">
	<div class="modal-dialog" role="document">
		<?php echo form_open('#', array('name' => 'frmSaveModuleSettings', 'id' => 'frmSaveModuleSettings', 'class' => 'sign-box')); ?>
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="mdlAddNewModuleLabel">Save Module Settings</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>

			<div class="modal-body">
				<form>
					<div class="form-group">
						<label for="module_name" class="col-form-label">Module Name:</label>
						<input type="hidden" name="parent_id" class="form-control parent_id" id="parent_id"
							value="<?=isset($this->data['parent_id']) ? $this->data['parent_id'] : ''?>">
						<input type="hidden" name="admin_module_id" class="form-control admin_module_id" id="admin_module_id">
						<input type="text" name="module_name" class="form-control" id="module_name" placeholder="Note: Characters, White space and & allowed">
					</div>
					<div class="form-group">
						<label for="icon" class="col-form-label">Icon:</label>
						<input type="text" name="icon" class="form-control" id="icon" placeholder="eg. fa fa-user">
					</div>
					<div class="form-group">
						<label for="recipient-name" class="col-form-label">Operations:</label>
						<select name="operations[]" id="operations"  class="form-control select2" multiple="multiple" required="required">
						<option value="view">View</option>
						<option value="add">Add</option>
						<option value="edit">Edit</option>
						<option value="delete">Delete</option>
						</select>
					</div>
				</form>
			</div>

			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				<button type="submit" class="btn btn-primary">Submit</button>
			</div>
		</div>
		<?php echo form_close(); ?>
	</div>
</div>


<!-- ADMIN ROLE MODAL -->
<div class="modal fade" id="mdlAddNewRole" tabindex="-1" role="dialog" aria-labelledby="mdlAddNewModuleLabel"
	aria-hidden="true">
	<div class="modal-dialog" role="document">
		<?php echo form_open('#', array('name' => 'frmAddNewRole', 'id' => 'frmAddNewRole', 'class' => 'sign-box')); ?>
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="mdlAddNewModuleLabel">Save Role</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>

			<div class="modal-body">
				<form>
					<div class="form-group">
						<label for="user_type" class="col-form-label">Role Name:</label>
						<input type="hidden" name="admin_usertype_id" class="form-control admin_usertype_id" id="admin_usertype_id">
						<input type="text" name="user_type" class="form-control" id="user_type">
					</div>
				</form>
			</div>

			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				<button type="submit" class="btn btn-primary">Submit</button>
			</div>
		</div>
		<?php echo form_close(); ?>
	</div>
</div>


<!-- Save Admin MODAL -->
<div class="modal fade" id="mdlSaveAdmin" tabindex="-1" role="dialog" aria-labelledby="mdlSaveAdminLabel"
	aria-hidden="true">
	<div class="modal-dialog" role="document">
		<?php echo form_open('#', array('name' => 'frmSaveAdmin', 'id' => 'frmSaveAdmin', 'class' => 'sign-box')); ?>
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="mdlSaveAdminLabel">Save Admin Details</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>

			<div class="modal-body">
				<form>
					<div class="form-group">
						<label for="first_name" class="col-form-label">First Name:</label>
						<input type="hidden" name="admin_id" class="form-control admin_id" id="admin_id">
						<input type="text" name="first_name" class="form-control" id="first_name">
					</div>

					<div class="form-group">
						<label for="middle_name" class="col-form-label">Middle Name:</label>
						<input type="text" name="middle_name" class="form-control" id="middle_name">
					</div>

					<div class="form-group">
						<label for="last_name" class="col-form-label">Last Name:</label>
						<input type="text" name="last_name" class="form-control" id="last_name">
          </div>

          <div class="form-group">
						<label for="last_name" class="col-form-label">Email Address:</label>
						<input type="text" name="email" class="form-control" id="email">
          </div>


          <div class="form-group">
						<label for="last_name" class="col-form-label">Select Role:</label>
						<select name="admin_usertype_id" id="admin_usertype_id" class="form-control">
              <option value="">Select Role</option>
            </select>
          </div>

				</form>
			</div>

			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				<button type="submit" class="btn btn-primary">Submit</button>
			</div>
    </div>

    <?php echo form_close(); ?>

	</div>
</div>

<!-- Setting -->

<div class="modal fade" id="mdlSetting" tabindex="-1" role="dialog" aria-labelledby="mdlSettingLabel"
	aria-hidden="true">
	<div class="modal-dialog" role="document">
		<?php echo form_open('#', array('name' => 'frm_setting', 'id' => 'frm_setting', 'class' => 'sign-box')); ?>
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="mdlSettingLabel">Save Settings</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>

			<div class="modal-body">
				<form>
					<div class="form-group">
						<label for="setting_key" class="col-form-label">Setting key:</label>
						<input type="hidden" name="setting_id" class="form-control setting_id" id="setting_id">
						<input type="text" name="setting_key" class="form-control" id="setting_key">
					</div>

					<div class="form-group">
						<label for="setting_value" class="col-form-label">Setting value:</label>
						<input type="text" name="setting_value" class="form-control" id="setting_value">
					</div>

				</form>
			</div>

			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				<button type="submit" class="btn btn-primary">Submit</button>
			</div>
    </div>

    <?php echo form_close(); ?>

	</div>
</div>


<!-- DEMO/SAMPLE -->
<div class="modal fade" id="mdlDemo" tabindex="-1" role="dialog" aria-labelledby="mdlAddNewModuleLabel"
	aria-hidden="true">
	<div class="modal-dialog" role="document">
		<?php echo form_open('#', array('name' => 'frmDemo', 'id' => 'frmDemo', 'class' => 'sign-box')); ?>
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="mdlDemoLabel">Save Role</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>

			<div class="modal-body">
				<form>
					<div class="form-group">
						<label for="field_name" class="col-form-label">Demo Name:</label>
						<input type="hidden" name="id" class="form-control id" id="id">
						<input type="text" name="field_name" class="form-control" id="field_name">
					</div>
				</form>
			</div>

			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
				<button type="submit" class="btn btn-primary">Submit</button>
			</div>
		</div>
		<?php echo form_close(); ?>
	</div>
</div>


