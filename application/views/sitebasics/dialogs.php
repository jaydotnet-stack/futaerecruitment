	<div id="questiondialog" class="modal hide fade" tabindex="-1" data-backdrop="static" data-keyboard="false" style="position: absolute; top:50%; left:50%;">
		<div class="modal-header">
			<h3>FUTA eRecruitment Manager</h3>
		</div>
		<div class="modal-body">
			<p align="justify" id="questionmsg"></p>
		</div>
		<div class="modal-footer">
			<button type="button" data-dismiss="modal" class="btn blue">Continue Task</button>
			<button type="button"  class="btn" id="dtcancel">Cancel</button>
		</div>
	</div>	

	<div id="saveddialog" class="modal hide fade" tabindex="-1" data-backdrop="static" data-keyboard="false" style="position: absolute; top:50%; left:50%;">
		<div class="modal-header">
			<h3>FUTA eRecruitment Manager</h3>
		</div>
		<div class="modal-body" id="sdmsg">
			<p>Record saved successfully</p>
		</div>
		<div class="modal-footer">
			<button type="button" data-dismiss="modal" class="btn blue">OK</button>
		</div>
	</div>

	<div id="updateddialog" class="modal hide fade" tabindex="-1" data-backdrop="static" data-keyboard="false" style="position: absolute; top:50%; left:50%;">
		<div class="modal-header">
			<h3>FUTA eRecruitment Manager</h3>
		</div>
		<div class="modal-body">
			<p>Record updated successfully</p>
		</div>
		<div class="modal-footer">
			<button type="button" data-dismiss="modal" class="btn blue">OK</button>
		</div>
	</div>


	<div id="deletedialog" class="modal hide fade" tabindex="-1" data-backdrop="static" data-keyboard="false" style="position: absolute; top:50%; left:50%;">
		<div class="modal-header">
			<h3>FUTA eRecruitment Manager</h3>
		</div>
		<div class="modal-body">
			<p>Record deleted successfully</p>
		</div>
		<div class="modal-footer">
			<button type="button" data-dismiss="modal" class="btn blue">OK</button>
		</div>
	</div>

	<div id="errordialog" class="modal hide fade" tabindex="-1" data-backdrop="static" data-keyboard="false" style="position: absolute; top:50%; left:50%;">
		<div class="modal-header">
			<h3>FUTA eRecruitment Manager</h3>
		</div>
		<div class="modal-body">
			<p>Unknown error occured! Please contact the administrator</p>
		</div>
		<div class="modal-footer">
			<button type="button" data-dismiss="modal" class="btn red">Cancel</button>
		</div>
	</div>

	<div id="anydialog" class="modal hide fade" tabindex="-1" data-backdrop="static" data-keyboard="false" style="position: absolute; top:50%; left:50%;">
		<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
			<h3>FUTA eRecruitment Manager</h3>
		</div>
		<div class="modal-body">
			<p align="justify"><span id="anymsg" name="anymsg"></span></p>
			
		</div>
		<div class="modal-footer">
			<button type="button"  data-dismiss="modal" class="btn red" id="anycancel" name="anycancel">Close</button>
		</div>
	</div>

	<div id="screenanydialog" class="modal hide fade" tabindex="-1" data-backdrop="static" data-keyboard="false">
		<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
			<h3>OLEVEL/DE RESULT CONFIRMATION</h3>
		</div>
		<div class="modal-body">
			<p align="justify"><span id="screenanymsg" name="screenanymsg"></span></p>
			
		</div>
		<div class="modal-footer">
			<button type="button"  data-dismiss="modal" class="btn red" id="anycancel" name="anycancel">Close</button>
		</div>
	</div>

	<div id="anyyesnodialog" class="modal hide fade" tabindex="-1" data-backdrop="static" data-keyboard="false" style="position: absolute; top:50%; left:50%;">
		<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
			<h3>FUTA eRecruitment Manager</h3>
		</div>
		<div class="modal-body">
			<p align="justify"><span id="anyyesnomsg" name="anyyesnomsg"></span></p>
		</div>
		<div class="modal-footer">
			<button id="btnyes" type="button" data-dismiss="modal" value="0" onclick="actionyesno(this.value)" class="btn green">Yes</button>
			<button id="btnno" type="button" data-dismiss="modal" class="btn red">No</button>
		</div>
	</div>

	<div id="dialog_confirm" title="Delete Record?" class="hide">
		<p><span class="icon icon-warning-sign"></span>
			<span id="anyyesnomsgjq" name="anyyesnomsgjq"></span>
		</p>
	</div>


	<div id="anydialogextra" class="modal hide fade" tabindex="-1" data-backdrop="static" data-keyboard="false" style="position: absolute; top:50%; left:50%;">
		<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
			<h3><span id="extraheader"></span></h3>
		</div>
		<div class="modal-body">
			<p align="justify"><span id="anymsgextra" name="anymsgextra"></span></p>
		</div>
		<div class="modal-footer">
			<button type="button"  data-dismiss="modal" class="btn blue">Cancel</button>
		</div>
	</div>

	<div id="exdialog" class="modal hide fade" tabindex="-1" data-focus-on="input:first">
		<div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
			<h3>FUTA eRecruitment Manager</h3>
		</div>
		<div class="modal-body">
			<input type="hidden" id="exdialogref" name="exdialogref">
			<input type="hidden" id="exvoteid" name="exvoteid">
			<p id="extitle" style='color:blue;'><b>VOTE FOR/AGAINST THIS AGENDA ITEM</b></p>
			<hr style=" border-top: 1px dashed black;">
			<p id="exmsg"></p>
			<hr style=" border-top: 1px dashed black;">
			<div class="control-group">
				<label class="control-label"><h3 style="color: blue;">VOTE OPTIONS</h3></label>
				<div class="controls" style="padding-left: 5%;">
					<label class="radio">
						<div class="radio">
							<span>
								<input type="radio" id="voteoptions1" name="voteoptions" value="1" checked="true" style="height:50px !important;width:50px !important; accent-color: green;">
							</span>
						</div>
						<span><b>VOTE FOR</b></span>
					</label>
					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
					<label class="radio">
						<div class="radio">
							<span class="checked">
								<input type="radio" id="voteoptions2" name="voteoptions" value="0" style="height:50px !important;width:50px !important; accent-color: red;">								
							</span>
						</div>
						<span><b>VOTE AGAINST</b></span>
					</label>  
				</div>
			</div>
		</div>
		<div class="modal-footer">
			<button type="button" class="btn blue" id="btnvote">Cast Your Vote</button>
			<button type="button" class="btn green" id="btnvoteresult">Check Vote Result</button>
			<button type="button" data-dismiss="modal" class="btn black" id="btnvoteclose">Close Vote Window</button>
			
		</div>
	</div>

	<a id="openquestiondialog" class="btn" data-toggle="modal" href="#questiondialog" style="display:none"></a>						
	<a id="opensaveddialog" class="btn" data-toggle="modal" href="#saveddialog" style="display:none"></a>						
	<a id="openupdateddialog" class="btn" data-toggle="modal" href="#updateddialog" style="display:none"></a>	
	<a id="opendeletedialog" class="btn" data-toggle="modal" href="#deletedialog" style="display:none"></a>	
	<a id="openerrordialog" class="btn" data-toggle="modal" href="#errordialog" style="display:none"></a>
	<a id="openanydialog" class="btn" data-toggle="modal" href="#anydialog" style="display:none"></a>  						
	<a id="openscreenanydialog" class="btn" data-toggle="modal" href="#screenanydialog" style="display:none"></a>  						
	<a id="openanyyesnodialog" class="btn" data-toggle="modal" href="#anyyesnodialog" style="display:none"></a> 
	<a id="openreginfodialogextra" class="btn" data-toggle="modal" href="#anydialogextra" style="display:none"></a> 		
	<a id="openexdialog" class="btn" data-toggle="modal" href="#exdialog" style="display:none"></a>