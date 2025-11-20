<?php
	error_reporting(0);
	session_start();
	require('fpdf.php');
	class myPDF extends FPDF{
		function header(){			
			$HeadTitle = $_SESSION['title'];
			$imageref = base_url().'assets/img/deluxepro.png';			
			$this->Image($imageref,10,6);
			$this->SetFont('Arial','B',14);
			$this->Cell(305,5,'UNIVERSITY OF MEDICAL SCIENCES',0,0,'C');
			$this->Ln();
			$this->Ln();
			$this->SetFont('Arial','B',12);
			$this->Cell(305,4,'ONDO, ONDO STATE, NIGERIA.',0,0,'C');
			$this->Ln();
			$this->Ln();
			$this->SetFont('courier','BU',11);
			$this->Cell(305,5,$HeadTitle,0,0,'C');
			$this->Ln();
			$this->Ln();
			$this->SetFont('courier','BU',11);
			$this->Cell(305,1,'ATTENDANCE LIST',0,0,'C');
			# Watemark Image
			# -------------	
			$imageref = base_url().'assets/img/watermark.jpg';			
			$this->Image($imageref,65,42,150,160);
			#                      COL       HEIGHT 
			$this->Ln(8);

			$this->SetFont('courier','B',10);			
			$this->Cell(8,5,'# ',1,0,'R');
			$this->Cell(105,5,'FULL NAME',1,0,'L');	
			$this->Cell(95,5,'DESIGNATION',1,0,'L');
			$this->Cell(70,5,'REMARKS',1,0,'L');
			$this->Ln();	
		}
	
		function footer(){
			$this->SetY(-15);				
			$this->SetFont('Arial','',8);
			$this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
		}

		function viewTable(){	
			$senators = $_SESSION['attendees'];
			$sno=0;
			$this->SetFont('courier','B',10);	
			foreach($senators as $tr){				
				$sno++;
				$row 	 	 = explode("|",$tr);
				$name    	 = trim($row[0]);
				$remarks 	 = trim($row[1]);
				$designation = trim($row[2]);
				$this->Cell(8,5,$sno,1,0,'R');
				$this->Cell(105,5,$name,1,0,'L');	
				$this->Cell(95,5,$designation,1,0,'L');
				$this->Cell(70,5,$remarks,1,0,'L');
				$this->Ln();				
			}
		}
	}
	$pdf = new myPDF();
	$pdf->AliasNbPages();
	$pdf->AddPage('L','A4',0);
	//$pdf->headerTable();
	$pdf->viewTable();
	
	$pdf->Output();
?>