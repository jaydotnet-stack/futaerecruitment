	function initializer(){
		DataFormatWithDataTable();
		resetentry();
	}
	
	function resetentry(){
		emptyentry();
		let transactiondate = "<?php echo date("d/m/Y"); ?>";
		$("#transactiondate").val(transactiondate);
	}	
	
	function emptyentry(){
		$("#itemno").val('');
		$("#itemname").val('');
		$("#unitprice").val('0');
		$("#quantity").val('0');
		$("#totalamount").val('0');
		$("#rectag").val('0');
	}

	function priceselect(getValue,btnval){
		let unitprice = parseFloat(getValue); 
		unitprice = unitprice.toFixed(2); 
		$("#unitprice").val(unitprice);
		$("#price1").css("background-color", "#E9E9E9");
		$("#price2").css("background-color", "#E9E9E9");
		$("#price3").css("background-color", "#E9E9E9");
		btnref = "#price"+btnval;
		$(btnref).css("background-color", "#CCFFCC");
		computetotal();
		document.getElementById("quantity").focus();
	}

	function computetotal(){
		getunitprice 	= $("#unitprice").val().trim();
		getquantitly 	= $("#quantity").val().trim();

		if (getunitprice==''){
			getunitprice = "0";
		}
		if (getquantitly==''){
			getquantitly = "0"
		}

		getunitprice	=	parseFloat(getunitprice);
		getquantitly	=	parseFloat(getquantitly);

		gettotalamt  	=	getunitprice * getquantitly;
		gettotalamt		=	parseFloat(gettotalamt);
		gettotalamt		=	gettotalamt.toFixed(2);
		$("#totalamount").val(gettotalamt);
	}


	function Keytrap(event,getValue){ 							
		var getKey=event.keyCode;			
		if (getKey==13 || getKey==9){
			if (getValue==0){
				document.getElementById("quantity").focus();						
			}else if (getValue==2){
				addToGrid();
			}
		}
	}	
	
	
	function editrec(getitemref){
		resetentry();
		let formdata = "itemref="+getitemref;
		$.post("<?php echo site_url('/fetchrecords/fetchspecificitem'); ?>",formdata).done(function(data){
			if (data!=0){
				getrow = $.parseJSON(data);
				$("#itemno").val(getrow.itemno);
				$("#itemname").val(getrow.itemname);
				$("#price1").val(getrow.retailprice);
				$("#price2").val(getrow.whosaleprice);
				$("#price3").val(getrow.specialprice);
				priceselect(getrow.retailprice,1);
				$("#rectag").val('1');					
			}
		})
	}	
	
	function addToGrid() {
	   var cartref = $("#cartref").val();
	   cartref=parseInt(cartref)+1;
	   $("#cartref").val(cartref);

	   rowref = "itemref"+cartref;

	   hsprid = "spr"+cartref;
	   hqtyid = "qty"+cartref;
	   htotid = "tot"+cartref;
	   ttodal = "ttot"+cartref;      

	   let itemno 		= 	$("#itemno").val().trim();
	   let itemname 	=	$("#itemname").val().trim();
	   let unitprice 	=	$("#unitprice").val().trim();
	   let quantity 	=	$("#quantity").val().trim();
	   let totalamount 	=	$("#totalamount").val().trim();      

	   //----------------------------------------------------------------------------------------------------
	   let hproductcode  =   "<input type='hidden'  name='hproductcode[]'  value='" + itemno + "' >";
	   let hproductname  =   "<input type='hidden'  name='hproductname[]'  value='" + itemname + "' >";
	   let hsellingprice =   "<input type='hidden'  name='hsellingprice[]' value='" + unitprice + "' id='"+hsprid+"'>";
	   let htotal        =   "<input type='hidden'  name='htotal[]' value='" + totalamount + "' id='"+htotid+"'>";
	   let thidden 		 = 	 hproductcode + hproductname + hsellingprice + htotal ;
	   //----------------------------------------------------------------------------------------------------

		r1 = "<tr id='"+rowref+"'>";
			r2 =  "<td>" + itemname +thidden + "</td>";
			r3 =  "<td style='text-align:right;'>" + unitprice + "</td>";
			r4 =  "<td>" + "<input type='number' value='"+ quantity +"' name='hquantity[]' id='"+hqtyid+"' onclick='updatesale("+cartref+")' onkeyup='updatesale("+cartref+")' style='text-align:center; width:90%;'>" + "</td>";
			r5 =  "<td style='text-align:right;'> <strong id='"+ttodal+"'>"+totalamount+"</strong> </td>";
			r6 =  "<td style='text-align:center;'>" + "<button type='button' value='"+cartref+"' onclick='removecartitem(this.value);' style='background-color:red'>X</button>" + "</td>";
		r7 = "</tr>";
		let row = r1+r2+r3+r4+r5+r6+r7;

		$('#tblcart').append(row); 
		$("#tblcart").trigger("liszt:updated");
	}

	function updatesale(getref){
		let hspr    = "#spr"+getref;
		let hqty    = "#qty"+getref;
		let htot    = "#tot"+getref;
		let ttodal  = "#ttot"+getref;

		let sellingprice = $(hspr).val();
		let quantity     = $(hqty).val();

		let ComputeTotal = parseFloat(sellingprice)*parseFloat(quantity);
		ComputeTotal     = ComputeTotal.toFixed(2);

		$(htot).val(ComputeTotal);
		$(ttodal).text(ComputeTotal);

		//computegrandtotal();

	}

  function removecartitem(getref){
	 var rowref = "#itemref"+getref;
	 $(rowref).remove();

	var carttotal = $("#cartcount").text();
	carttotal = parseInt(carttotal) - 1;
	$("#cartcount").text(carttotal);

	$("#tblcart").trigger("liszt:updated");
	// computegrandtotal();
  }  	
	
	
	