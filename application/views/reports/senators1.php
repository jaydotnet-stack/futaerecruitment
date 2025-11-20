<?php
	error_reporting(0);
	session_start();
		
	$GLOBALS['gv'] = 0;
	require('fpdf.php');
	class myPDF extends FPDF{
		function header(){			
			$HeadTitle = "LIST OF CURRENT INTERNAL SENATE MEMBERS";
			$imageref = base_url().'assets/img/deluxepro.png';			
			$this->Image($imageref,10,6);
			$this->SetFont('Arial','B',14);
			$this->Cell(180,5,'UNIVERSITY OF MEDICAL SCIENCES',0,0,'C');
			$this->Ln();
			$this->Ln();
			$this->SetFont('Arial','B',12);
			$this->Cell(180,4,'ONDO, ONDO STATE, NIGERIA.',0,0,'C');
			$this->Ln();
			$this->Ln();
			$this->SetFont('courier','BU',11);
			$this->Cell(180,5,$HeadTitle,0,0,'C');

			# Watemark Image
			# -------------	
			$imageref = base_url().'assets/img/watermark.jpg';			
			$this->Image($imageref,35,40,150,220);
			
			$this->Ln(10);

			$this->SetFont('courier','B',10);			
			$this->Cell(8,5,'# ',1,0,'R');
			$this->Cell(34,5,'STAFF ID',1,0,'L');
			$this->Cell(85,5,'FULL NAME',1,0,'L');	
			$this->Cell(65,5,'EMAIL ADDRESS',1,0,'L');
			$this->Ln();	
		}
	
		function footer(){
			$this->SetY(-15);				
			$this->SetFont('Arial','',8);
			$this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
		}

		function viewTable(){	
			$senators = $_SESSION['senatorsarr'];
			$sno=0;
			$this->SetFont('courier','B',10);	
			foreach($senators as $tr){				
				$sno++;
				/*
				if (is_numeric($tr->title)==1){
					$name = trim($tr->lname). " " .trim($tr->fname). " " .trim($tr->oname);
				}else{
					$name = trim($tr->title). " " .trim($tr->lname). " " .trim($tr->fname). " " .trim($tr->oname);
				}
				*/
				$sname  = strtoupper(trim($tr->lname));
				$onames = strtolower(trim($tr->fname). " " .trim($tr->oname));
				$onames = ucwords($onames);
				$name   = $sname. ", ".$onames;
				$this->Cell(8,5,$sno,1,0,'R');
				$this->Cell(34,5,$tr->staffid,1,0,'L');
				$this->Cell(85,5,$name,1,0,'L');	
				$this->Cell(65,5,$tr->email,1,0,'L');
				$this->Ln();				
			}
		}
	}
	$pdf = new myPDF();
	$pdf->AliasNbPages();
	$pdf->AddPage('P','A4',0);
	//$pdf->headerTable();
	$pdf->viewTable();
	
	$pdf->Output();
?>