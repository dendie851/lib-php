<?php 
/*******************************************************************************                                                      
* Pustaka:    Waktu-D                                                          *
* Versi:      2                                                                *
* Tanggal:    24-10-2006                                                       *
* Pembuat:    Dendie                                                           *
* License:    Freeware                                                         *
* Versi PHP:  >= 5.0.0                                                         *
*																			   *
* Class ini digunakan untuk menghitung waktu                                   *   
*																			   *
* Anda boleh menggunakan,memodifikasi selama Anda ingin            			   *                                                                  
*******************************************************************************/

class waktu
{
    //Private atribut
	private $MulaiHitung;       //Untuk menyimpan waktu mulai menghitung

	function SelisihTgl($ArgTglMulai,$ArgTglAkhir)
	{
	   //Mengambil nomor hari,bulan dan tahun
	   $MulaiHari=substr($ArgTglMulai,0,2);
	   $MulaiBulan=substr($ArgTglMulai,3,2);
	   $MulaiTahun=substr($ArgTglMulai,6,4);
	   $AkhirHari=substr($ArgTglAkhir,0,2);
	   $AkhirBulan=substr($ArgTglAkhir,3,2);
	   $AkhirTahun=substr($ArgTglAkhir,6,4);
	   //Koversi menjadi satuan mikro detik
	   $MulaiTgl=mktime(0,0,0,$MulaiBulan,$MulaiHari,$MulaiTahun);
	   $AkhirTgl=mktime(0,0,0,$AkhirBulan,$AkhirHari,$AkhirTahun);
	   return ($AkhirTgl-$MulaiTgl)/86400;	  
	}
	
	function SelisihJam($ArgJamMulai,$ArgJamAkhir)
	{
	    //Inisialisasi kondisi
		$StatusDetik=0;
		$StatusMenit=0;
		//Mengambil jam,menit dan detik
		$MulaiJam=substr($ArgJamMulai,0,2);
		$MulaiMenit=substr($ArgJamMulai,3,2);
		$MulaiDetik=substr($ArgJamMulai,6,2);
		$AkhirJam=substr($ArgJamAkhir,0,2);
		$AkhirMenit=substr($ArgJamAkhir,3,2);
		$AkhirDetik=substr($ArgJamAkhir,6,2);
		//Menghitung Detik
		if($MulaiDetik > $AkhirDetik)
		{
		   $FinalDetik=60-($MulaiDetik-$AkhirDetik);
		   $StatusDetik=1;
		}
		else
		   $FinalDetik=$AkhirDetik-$MulaiDetik;
		//Menghitung Menit   
		if($MulaiMenit > $AkhirMenit)  
		{ 
		   $FinalMenit=60-($MulaiMenit-$AkhirMenit);
		   $StatusMenit=1;
		   if($StatusDetik==1)
		      $FinalMenit=$FinalMenit+1;
		}
		else
		{
		   $FinalMenit=$AkhirMenit-$MulaiMenit;
		   if($StatusDetik==1)
		      $FinalMenit=$FinalMenit+1;
	    }
		//Menghitung Jam   
		$FinalJam=$AkhirJam-$MulaiJam; 
		if($StatusMenit==1)
		   $FinalJam=$FinalJam-1;   
		return str_pad($FinalJam,2,'0',STR_PAD_LEFT).':'.
			   str_pad($FinalMenit,2,'0',STR_PAD_LEFT).':'.	
			   str_pad($FinalDetik,2,'0',STR_PAD_LEFT);
 	}

	function DetikKeJam($ArgDetik)
	{
	  //Koversi detik ke jam
	  $jam=floor($ArgDetik/3600);
	  $menit=$ArgDetik-$jam*3600;
	  $menit=floor($menit/60);
	  $detik=$ArgDetik-$jam*3600-$menit*60;
	  return str_pad($jam,2,'0',STR_PAD_LEFT).':'.
	         str_pad($menit,2,'0',STR_PAD_LEFT).':'.
			 str_pad($detik,2,'0',STR_PAD_LEFT);
	}

	function HariKeTahunBulan($ArgHari)
	{
	  //Koversi ke waktu dan bulan
	  $tmpTahun = (int) ($ArgHari/365);  	
	  $tmpBulan = round((($ArgHari/365) - $tmpTahun) * 10);

	  return $tmpTahun.' Tahun '.' '.$tmpBulan.' Bulan';	
	}
	
	function MulaiHitung()
	{
	   //Mulai menghitung
	   $TmpMulaiHitung=explode(' ',microtime());
	   $this->MulaiHitung=$TmpMulaiHitung[0] + $TmpMulaiHitung[1];
	}
	
	function AkhirHitung()
	{
		//Akhir Hitung
		$TmpAkhirHitung=explode(' ',microtime());
		$AkhirHitung=$TmpAkhirHitung[0] + $TmpAkhirHitung[1];
		$WaktuLoading=$AkhirHitung-$this->MulaiHitung;
		$WaktuLoading=number_format($WaktuLoading,7);
		return $WaktuLoading;
	}
}
?>
