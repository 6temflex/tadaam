<?php

// ==========================================================
// =
// =
// =	CLASSE QUI VA GERER LES STATS
// =
// =
// ==========================================================
// fonctions
// ----------------
// 
// 
//
// mails
// 
// LES CHAMPS
// ---------------
	// `demandeID`,
	// `demandeHT` ,
	// `demandeTTC`,
	// `demandeQTT` ,
	// `demandeCommissionMontant` ,
	// `demandeCommissionnable` ,
	// `demandeDateDemande`,
	// `demandeDateDemandeMois` ,
	// `demandeDateDemandeYear` ,
	// `demandeDateTermine` ,
	// `demandeDateTermineMois` ,
	// `demandeDateTermineYear` ,
	// `demandeCategorieID` ,
	// `demandeCategorieNom` ,
	// `demandeSousCategorieID` ,
	// `demandeSousCategorieNom` ,
	// `prestaID` ,
	// `prestaNom` ,
	// `serviceID` ,
	// `serviceNom` ,
	// `serviceCommissionnable` ,
	// `clientID` ,
	// `clientNom` ,                          
	// `appartementID` ,
	// `appartementNom` ,
	// `residenceID` ,
	// `residenceNom` ,
	// `intervenantOuvertID` ,
	// `intervenantOuvertNom` ,
	// `intervenantFermeID` ,
	// `intervenantFermeNom` ";	


class Class_Statistiques //extends 
{

	// ================================================================
	// = 
	// = CONSTANTES
	// =
	// ================================================================
	//const _SMS_TAILLE_MAX_ = 153;

	// ================================================================
	// = 
	// = PROPRIETES
	// =
	// ================================================================
	private $_debugQuery;
	private 	$_query; 
	private 	$_argsQuery;
	
	public 	$_tabAllStatsInfos;

	private $_tableStat ;


	// ================================================================
	// = 
	// = CONSTRUCTEURS
	// =
	// ================================================================
	function __construct($args = "" ) 
    {
    	$this->_debugQuery = true;
    	$this->_tableStat = "6tem9_statistiques";

    	$this->_tabAllStatsInfos = 
    	[
    		  0 => ["nom"=>"TABLEAU DE BORD" , "droits" => "concierge"]
    		, 1 => ["nom"=>"TOP 20 CA TTC (ANNUEL)" , "droits" => "concierge"]
    		, 2 => ["nom"=>"TOP 20 CA TTC (MENSUEL)" , "droits" => "concierge"]
    		, 3 => ["nom"=>"TOP 20 commissions (ANNUEL)" , "droits" => "concierge"]
    		, 4 => ["nom"=>"TOP 20 commissions (MENSUEL)" , "droits" => "concierge"]
    		, 5 => ["nom"=>"CA TTC / Résidence (ANNUEL)" , "droits" => "concierge"]
    		, 6 => ["nom"=>"CA TTC / Résidence (MENSUEL)" , "droits" => "concierge"]
    		, 7 => ["nom"=>"CA TTC / Résidence / Concierge (ANNUEL)" , "droits" => "concierge"]
    		, 8 => ["nom"=>"CA TTC / Résidence / Concierge (MENSUEL)" , "droits" => "concierge"]
    		, 9 => ["nom"=>"CA TTC / Résidence / Prestataire (ANNUEL)" , "droits" => "concierge"]
    		, 10 => ["nom"=>"CA TTC / Résidence / Prestataire (MENSUEL)" , "droits" => "concierge"]
    		, 11 => ["nom"=>"CA TTC / Prestataire (MENSUEL)" , "droits" => "concierge"]
    		, 12 => ["nom"=>"CA TTC / Prestataire (MENSUEL)" , "droits" => "concierge"]
    		, 13 => ["nom"=>"CA TTC / Prestataire / Résidence (ANNUEL)" , "droits" => "concierge"]
    		, 14 => ["nom"=>"CA TTC / Prestataire / Résidence (MENSUEL)" , "droits" => "concierge"]
    		, 15 => ["nom"=>"CA TTC / Résidence mensuel (sur l'ANNUEL)" , "droits" => "concierge"]
    	];

	}

	// ================================================================
	// = 
	// = ACCESSEURS
	// =
	// ================================================================
	// public function getTokenSMS() 	{ return $this->tokenSMS; }
	// public function getSender() 	{ return $this->sender; }

	

	// =================================================================
	// =
	// =	LANCER UNE REQUETE
	// =	
	// =================================================================
	private function doQuery()
	{
		global $wpdb;

		$tab = $wpdb->get_results(
		   	$wpdb->prepare(
			     $this->_query
			   , $this->_argsQuery
			)
		);
        if (get_current_user_id() == 7 && $this->_debugQuery)
        {
        	echo htmlspecialchars( $wpdb->last_query, ENT_QUOTES );
        	//echo '<br>'.htmlspecialchars( $wpdb->last_error, ENT_QUOTES );
        }

		return $tab;
	}

	// Tous les titres des stats
	public function getTitle($whichStat = 1)
	{
		// si on donne un nombre incohérent
		if ($whichStat > sizeof($this->_tabAllStatsInfos) ) $whichStat = 1;
		if ($whichStat < 0 ) $whichStat = 0;

		return $this->_tabAllStatsInfos[$whichStat]["nom"];
	}

	// =================================================================
	// =
	// =	TOUTES LES REQUETES
	// =	
	// =================================================================
	public function stat($whichStat = 1 ,  $args = [])
	{
		if ($whichStat == "" || $whichStat <1) $whichStat = 1;

		$name="stat".$whichStat;
		return $this->$name($args);		
	}
	// -------------------------------------------------------------------------------------------
    //
    // STAT 1 : TOP 20 CA TTC annuel 
    //
    // -------------------------------------------------------------------------------------------
    public function stat1( $args = [] )
    {    	
    	if (isset($args["year"]) && $args["year"] != "") $year = $args["year"];
    	else $year = date("Y");


    	$this->_argsQuery = [];
    	$this->_query =  " SELECT prestaID, prestaNom , count(demandeTTC) as nb , sum(demandeTTC) as TotalCA, sum(demandeCommissionMontant) as TotalCommission
    				FROM ".$this->_tableStat."
    				WHERE demandeDateExecutionYear = '%s' " ;
    	$this->_argsQuery[] = $year;

    	// -----------------------
    	// selection sur la résidence
    	// -----------------------
    	if (isset($args["residenceID"]) && $args["residenceID"]!= "")
    	{
    		$this->_query .= " AND ( ";
    		foreach ($args["residenceID"] as $key => $value) 
    		{
    			// si on a plusieurs résidence il faut un OR
    			if ($key >0) $this->_query .= " OR ";
	    		$this->_query .= "  residenceID = %d ";
	    		$this->_argsQuery[] = $value;
    		}
    		$this->_query .= " ) ";
    	}

    	$this->_query .= " GROUP BY prestaID ";
    	$this->_query .= " ORDER BY TotalCA desc ";
    	$this->_query .= " LIMIT 0,20 ";

    	return $this->doQuery();
    }
    // -------------------------------------------------------------------------------------------
    //
    // STAT 2 : TOP 20 CA TTC mensuel 
    //
    // -------------------------------------------------------------------------------------------
    public function stat2( $args = [] )
    {    	
    	if (isset($args["year"]) && $args["year"] != "") $year = $args["year"];
    	else $year = date("Y");
    	if (isset($args["month"]) && $args["month"] != "") $month = $args["month"];
    	else $month = date("m");


    	$this->_argsQuery = [];
    	$this->_query =  " SELECT prestaID, prestaNom , count(demandeTTC) as nb , sum(demandeTTC) as TotalCA, sum(demandeCommissionMontant) as TotalCommission
    				FROM ".$this->_tableStat."
    				WHERE demandeDateExecutionYear = '%s' " ;
    	$this->_argsQuery[] = $year;
		$this->_query .= " AND demandeDateExecutionMois = %d ";
		$this->_argsQuery[] = $month;

    	// -----------------------
    	// selection sur la résidence
    	// -----------------------
    	if (isset($args["residenceID"]) && $args["residenceID"]!= "")
    	{
    		$this->_query .= " AND ( ";
    		foreach ($args["residenceID"] as $key => $value) 
    		{
    			// si on a plusieurs résidence il faut un OR
    			if ($key >0) $this->_query .= " OR ";
	    		$this->_query .= "  residenceID = %d ";
	    		$this->_argsQuery[] = $value;
    		}
    		$this->_query .= " ) ";
    	}

    	$this->_query .= " GROUP BY prestaID ";
    	$this->_query .= " ORDER BY TotalCA desc ";
    	$this->_query .= " LIMIT 0,20 ";
    	
    	return $this->doQuery();
    }
    // -------------------------------------------------------------------------------------------
    //
    // STAT 3 : TOP 20 COMMISSION annuel 
    //
    // -------------------------------------------------------------------------------------------
    public function stat3( $args = [] )
    {    	
    	if (isset($args["year"]) && $args["year"] != "") $year = $args["year"];
    	else $year = date("Y");


    	$this->_argsQuery = [];
    	$this->_query =  " SELECT prestaID, prestaNom , count(demandeTTC) as nb , sum(demandeTTC) as TotalCA, sum(demandeCommissionMontant) as TotalCommission
    				FROM ".$this->_tableStat."
    				WHERE demandeDateExecutionYear = '%s' " ;
    	$this->_argsQuery[] = $year;

    	// -----------------------
    	// selection sur la résidence
    	// -----------------------
    	if (isset($args["residenceID"]) && $args["residenceID"]!= "")
    	{
    		$this->_query .= " AND ( ";
    		foreach ($args["residenceID"] as $key => $value) 
    		{
    			// si on a plusieurs résidence il faut un OR
    			if ($key >0) $this->_query .= " OR ";
	    		$this->_query .= "  residenceID = %d ";
	    		$this->_argsQuery[] = $value;
    		}
    		$this->_query .= " ) ";
    	}

    	$this->_query .= " GROUP BY prestaID ";
    	$this->_query .= " ORDER BY TotalCommission desc ";
    	$this->_query .= " LIMIT 0,20 ";

    	return $this->doQuery();
    }
    // -------------------------------------------------------------------------------------------
    //
    // STAT 4 : TOP 20 COMMISSION TTC mensuel 
    //
    // -------------------------------------------------------------------------------------------
    public function stat4( $args = [] )
    {    	
    	if (isset($args["year"]) && $args["year"] != "") $year = $args["year"];
    	else $year = date("Y");
    	if (isset($args["month"]) && $args["month"] != "") $month = $args["month"];
    	else $month = date("m");


    	$this->_argsQuery = [];
    	$this->_query =  " SELECT prestaID, prestaNom , count(demandeTTC) as nb , sum(demandeTTC) as TotalCA, sum(demandeCommissionMontant) as TotalCommission
    				FROM ".$this->_tableStat."
    				WHERE demandeDateExecutionYear = '%s' " ;
    	$this->_argsQuery[] = $year;
		$this->_query .= " AND demandeDateExecutionMois = %d ";
		$this->_argsQuery[] = $month;

    	// -----------------------
    	// selection sur la résidence
    	// -----------------------
    	if (isset($args["residenceID"]) && $args["residenceID"]!= "")
    	{
    		$this->_query .= " AND ( ";
    		foreach ($args["residenceID"] as $key => $value) 
    		{
    			// si on a plusieurs résidence il faut un OR
    			if ($key >0) $this->_query .= " OR ";
	    		$this->_query .= "  residenceID = %d ";
	    		$this->_argsQuery[] = $value;
    		}
    		$this->_query .= " ) ";
    	}

    	$this->_query .= " GROUP BY prestaID ";
    	$this->_query .= " ORDER BY TotalCommission desc ";
    	$this->_query .= " LIMIT 0,20 ";
    	
    	return $this->doQuery();
    }
	
	// -------------------------------------------------------------------------------------------
    //
    // STAT 5 : CA TTC /residence  (de la demande initiale) annuel en cours
    //
    // -------------------------------------------------------------------------------------------
    public function stat5( $args = [] )
    {    	
    	if (isset($args["year"]) && $args["year"] != "") $year = $args["year"];
    	else $year = date("Y");

    	$this->_argsQuery = [];
    	$this->_query =  " SELECT residenceID, residenceNom , count(demandeTTC) as nb , sum(demandeTTC) as TotalCA, sum(demandeCommissionMontant) as TotalCommission
    				FROM ".$this->_tableStat."
    				WHERE demandeDateExecutionYear = '%s' " ;
    	$this->_argsQuery[] = $year;

    	// -----------------------
    	// selection sur la résidence
    	// -----------------------
    	if (isset($args["residenceID"]) && $args["residenceID"]!= "")
    	{
    		$this->_query .= " AND ( ";
    		foreach ($args["residenceID"] as $key => $value) 
    		{
    			// si on a plusieurs résidence il faut un OR
    			if ($key >0) $this->_query .= " OR ";
	    		$this->_query .= "  residenceID = %d ";
	    		$this->_argsQuery[] = $value;
    		}
    		$this->_query .= " ) ";
    	}

    	$this->_query .= " GROUP BY residenceID ";
    	$this->_query .= " ORDER BY TotalCA desc ";
    	//$this->_query .= " LIMIT 0,20 ";

    	return $this->doQuery();
    }
    // -------------------------------------------------------------------------------------------
    //
    // STAT 6 : TOP 20 COMMISSION TTC mensuel 
    //
    // -------------------------------------------------------------------------------------------
    public function stat6( $args = [] )
    {    	
    	if (isset($args["year"]) && $args["year"] != "") $year = $args["year"];
    	else $year = date("Y");
    	if (isset($args["month"]) && $args["month"] != "") $month = $args["month"];
    	else $month = date("m");


    	$this->_argsQuery = [];
    	$this->_query =  " SELECT residenceID, residenceNom , count(demandeTTC) as nb , sum(demandeTTC) as TotalCA, sum(demandeCommissionMontant) as TotalCommission
    				FROM ".$this->_tableStat."
    				WHERE demandeDateExecutionYear = '%s' " ;
    	$this->_argsQuery[] = $year;
		$this->_query .= " AND demandeDateExecutionMois = %d ";
		$this->_argsQuery[] = $month;

    	// -----------------------
    	// selection sur la résidence
    	// -----------------------
    	if (isset($args["residenceID"]) && $args["residenceID"]!= "")
    	{
    		$this->_query .= " AND ( ";
    		foreach ($args["residenceID"] as $key => $value) 
    		{
    			// si on a plusieurs résidence il faut un OR
    			if ($key >0) $this->_query .= " OR ";
	    		$this->_query .= "  residenceID = %d ";
	    		$this->_argsQuery[] = $value;
    		}
    		$this->_query .= " ) ";
    	}

    	$this->_query .= " GROUP BY residenceID ";
    	$this->_query .= " ORDER BY TotalCommission desc ";
    	//$this->_query .= " LIMIT 0,20 ";
    	
    	return $this->doQuery();
    }
    // -------------------------------------------------------------------------------------------
    //
    // STAT 7 : CA TTC /residence / concierge (de la demande initiale) annuel en cours
    //
    // -------------------------------------------------------------------------------------------
    public function stat7( $args = [] )
    {    	
    	if (isset($args["year"]) && $args["year"] != "") $year = $args["year"];
    	else $year = date("Y");
    	// if (isset($args["month"]) && $args["month"] != "") $month = $args["month"];
    	// else $month = date("m");


    	$this->_argsQuery = [];
    	$this->_query =  " SELECT 	residenceID, 
    								residenceNom , 
    								count(demandeTTC) as nb , 
    								sum(demandeTTC) as TotalCA, 
    								sum(demandeCommissionMontant) as TotalCommission,
									intervenantOuvertNom 
    				FROM ".$this->_tableStat."
    				WHERE demandeDateExecutionYear = '%s' " ;
    	$this->_argsQuery[] = $year;
		// $this->_query .= " AND demandeDateExecutionMois = %d ";
		// $this->_argsQuery[] = $month;

    	// -----------------------
    	// selection sur la résidence
    	// -----------------------
    	if (isset($args["residenceID"]) && $args["residenceID"]!= "")
    	{
    		$this->_query .= " AND ( ";
    		foreach ($args["residenceID"] as $key => $value) 
    		{
    			// si on a plusieurs résidence il faut un OR
    			if ($key >0) $this->_query .= " OR ";
	    		$this->_query .= "  residenceID = %d ";
	    		$this->_argsQuery[] = $value;
    		}
    		$this->_query .= " ) ";
    	}

    	$this->_query .= " GROUP BY residenceID, intervenantOuvertNom  ";
    	$this->_query .= " ORDER BY TotalCA desc ";
    	//$this->_query .= " LIMIT 0,200 ";
    	
    	return $this->doQuery();
    }

    // -------------------------------------------------------------------------------------------
    //
    // STAT 8 : CA TTC /residence / concierge (de la demande initiale) mensuel
    //
    // -------------------------------------------------------------------------------------------
    public function stat8( $args = [] )
    {    	
    	if (isset($args["year"]) && $args["year"] != "") $year = $args["year"];
    	else $year = date("Y");
    	if (isset($args["month"]) && $args["month"] != "") $month = $args["month"];
    	else $month = date("m");


    	$this->_argsQuery = [];
    	$this->_query =  " SELECT 	residenceID, 
    								residenceNom , 
    								count(demandeTTC) as nb , 
    								sum(demandeTTC) as TotalCA, 
    								sum(demandeCommissionMontant) as TotalCommission,
									intervenantOuvertNom 
    				FROM ".$this->_tableStat."
    				WHERE demandeDateExecutionYear = '%s' " ;
    	$this->_argsQuery[] = $year;
		$this->_query .= " AND demandeDateExecutionMois = %d ";
		$this->_argsQuery[] = $month;

    	// -----------------------
    	// selection sur la résidence
    	// -----------------------
    	if (isset($args["residenceID"]) && $args["residenceID"]!= "")
    	{
    		$this->_query .= " AND ( ";
    		foreach ($args["residenceID"] as $key => $value) 
    		{
    			// si on a plusieurs résidence il faut un OR
    			if ($key >0) $this->_query .= " OR ";
	    		$this->_query .= "  residenceID = %d ";
	    		$this->_argsQuery[] = $value;
    		}
    		$this->_query .= " ) ";
    	}

    	$this->_query .= " GROUP BY residenceID, intervenantOuvertNom  ";
    	$this->_query .= " ORDER BY TotalCA desc ";
    	//$this->_query .= " LIMIT 0,200 ";
    	
    	return $this->doQuery();
    }
	// -------------------------------------------------------------------------------------------
    //
    // STAT 9 : CA TTC /résidence / Prestataire / mensuel en cours
    //
    // -------------------------------------------------------------------------------------------
    public function stat9( $args = [] )
    {    	
    	if (isset($args["year"]) && $args["year"] != "") $year = $args["year"];
    	else $year = date("Y");
    	if (isset($args["month"]) && $args["month"] != "") $month = $args["month"];
    	else $month = date("m");


    	$this->_argsQuery = [];
    	$this->_query =  " SELECT 	residenceID, 
    								residenceNom , 
    								count(demandeTTC) as nb , 
    								sum(demandeTTC) as TotalCA, 
    								sum(demandeCommissionMontant) as TotalCommission,
									prestaNom 
    				FROM ".$this->_tableStat."
    				WHERE demandeDateExecutionYear = '%s' " ;
    	$this->_argsQuery[] = $year;
		// $this->_query .= " AND demandeDateExecutionMois = %d ";
		// $this->_argsQuery[] = $month;

    	// -----------------------
    	// selection sur la résidence
    	// -----------------------
    	if (isset($args["residenceID"]) && $args["residenceID"]!= "")
    	{
    		$this->_query .= " AND ( ";
    		foreach ($args["residenceID"] as $key => $value) 
    		{
    			// si on a plusieurs résidence il faut un OR
    			if ($key >0) $this->_query .= " OR ";
	    		$this->_query .= "  residenceID = %d ";
	    		$this->_argsQuery[] = $value;
    		}
    		$this->_query .= " ) ";
    	}

    	$this->_query .= " GROUP BY residenceID, prestaID  ";
    	$this->_query .= " ORDER BY TotalCA desc ";
    	//$this->_query .= " LIMIT 0,200 ";
    	
    	return $this->doQuery();
    }
    // -------------------------------------------------------------------------------------------
    //
    // STAT 10 : CA TTC /résidence / Prestataire / mensuel en cours
    //
    // -------------------------------------------------------------------------------------------
    public function stat10( $args = [] )
    {    	
    	if (isset($args["year"]) && $args["year"] != "") $year = $args["year"];
    	else $year = date("Y");
    	if (isset($args["month"]) && $args["month"] != "") $month = $args["month"];
    	else $month = date("m");


    	$this->_argsQuery = [];
    	$this->_query =  " SELECT 	residenceID, 
    								residenceNom , 
    								count(demandeTTC) as nb , 
    								sum(demandeTTC) as TotalCA, 
    								sum(demandeCommissionMontant) as TotalCommission,
									prestaNom 
    				FROM ".$this->_tableStat."
    				WHERE demandeDateExecutionYear = '%s' " ;
    	$this->_argsQuery[] = $year;
		$this->_query .= " AND demandeDateExecutionMois = %d ";
		$this->_argsQuery[] = $month;

    	// -----------------------
    	// selection sur la résidence
    	// -----------------------
    	if (isset($args["residenceID"]) && $args["residenceID"]!= "")
    	{
    		$this->_query .= " AND ( ";
    		foreach ($args["residenceID"] as $key => $value) 
    		{
    			// si on a plusieurs résidence il faut un OR
    			if ($key >0) $this->_query .= " OR ";
	    		$this->_query .= "  residenceID = %d ";
	    		$this->_argsQuery[] = $value;
    		}
    		$this->_query .= " ) ";
    	}

    	$this->_query .= " GROUP BY residenceID, prestaID  ";
    	$this->_query .= " ORDER BY TotalCA desc ";
    	//$this->_query .= " LIMIT 0,200 ";
    	
    	return $this->doQuery();
    }
    	// -------------------------------------------------------------------------------------------
    //
    // STAT 11 : CA TTC / Prestataire / annuel en cours (de leur residence) 
    //
    // -------------------------------------------------------------------------------------------
    public function stat11( $args = [] )
    {    	
    	if (isset($args["year"]) && $args["year"] != "") $year = $args["year"];
    	else $year = date("Y");


    	$this->_argsQuery = [];
    	$this->_query =  " SELECT prestaID, prestaNom , count(demandeTTC) as nb , sum(demandeTTC) as TotalCA, sum(demandeCommissionMontant) as TotalCommission
    				FROM ".$this->_tableStat."
    				WHERE demandeDateExecutionYear = '%s' " ;
    	$this->_argsQuery[] = $year;

    	// -----------------------
    	// selection sur la résidence
    	// -----------------------
    	if (isset($args["residenceID"]) && $args["residenceID"]!= "")
    	{
    		$this->_query .= " AND ( ";
    		foreach ($args["residenceID"] as $key => $value) 
    		{
    			// si on a plusieurs résidence il faut un OR
    			if ($key >0) $this->_query .= " OR ";
	    		$this->_query .= "  residenceID = %d ";
	    		$this->_argsQuery[] = $value;
    		}
    		$this->_query .= " ) ";
    	}

    	$this->_query .= " GROUP BY prestaID ";
    	$this->_query .= " ORDER BY TotalCA desc ";
    	//$this->_query .= " LIMIT 0,20 ";

    	return $this->doQuery();
    }
    // -------------------------------------------------------------------------------------------
    //
    // STAT 12 : CA TTC / Prestataire / mensuel en cours (de leur residence) 
    //
    // -------------------------------------------------------------------------------------------
    public function stat12( $args = [] )
    {    	
    	if (isset($args["year"]) && $args["year"] != "") $year = $args["year"];
    	else $year = date("Y");
    	if (isset($args["month"]) && $args["month"] != "") $month = $args["month"];
    	else $month = date("m");


    	$this->_argsQuery = [];
    	$this->_query =  " SELECT prestaID, prestaNom , count(demandeTTC) as nb , sum(demandeTTC) as TotalCA, sum(demandeCommissionMontant) as TotalCommission
    				FROM ".$this->_tableStat."
    				WHERE demandeDateExecutionYear = '%s' " ;
    	$this->_argsQuery[] = $year;
		$this->_query .= " AND demandeDateExecutionMois = %d ";
		$this->_argsQuery[] = $month;

    	// -----------------------
    	// selection sur la résidence
    	// -----------------------
    	if (isset($args["residenceID"]) && $args["residenceID"]!= "")
    	{
    		$this->_query .= " AND ( ";
    		foreach ($args["residenceID"] as $key => $value) 
    		{
    			// si on a plusieurs résidence il faut un OR
    			if ($key >0) $this->_query .= " OR ";
	    		$this->_query .= "  residenceID = %d ";
	    		$this->_argsQuery[] = $value;
    		}
    		$this->_query .= " ) ";
    	}

    	$this->_query .= " GROUP BY prestaID ";
    	$this->_query .= " ORDER BY TotalCA desc ";
    	//$this->_query .= " LIMIT 0,20 ";
    	
    	return $this->doQuery();
    }
     // -------------------------------------------------------------------------------------------
    //
    // STAT 13 : CA TTC / Prestataire / Résidence (ANNUEL) 
    //
    // -------------------------------------------------------------------------------------------
    public function stat13( $args = [] )
    {    	
    	if (isset($args["year"]) && $args["year"] != "") $year = $args["year"];
    	else $year = date("Y");
    	// if (isset($args["month"]) && $args["month"] != "") $month = $args["month"];
    	// else $month = date("m");


    	$this->_argsQuery = [];
    	$this->_query =  " SELECT prestaID, prestaNom , residenceID , residenceNom, count(demandeTTC) as nb , sum(demandeTTC) as TotalCA, sum(demandeCommissionMontant) as TotalCommission
    				FROM ".$this->_tableStat."
    				WHERE demandeDateExecutionYear = '%s' " ;
    	$this->_argsQuery[] = $year;
		// $this->_query .= " AND demandeDateExecutionMois = %d ";
		// $this->_argsQuery[] = $month;

    	// -----------------------
    	// selection sur la résidence
    	// -----------------------
    	if (isset($args["residenceID"]) && $args["residenceID"]!= "")
    	{
    		$this->_query .= " AND ( ";
    		foreach ($args["residenceID"] as $key => $value) 
    		{
    			// si on a plusieurs résidence il faut un OR
    			if ($key >0) $this->_query .= " OR ";
	    		$this->_query .= "  residenceID = %d ";
	    		$this->_argsQuery[] = $value;
    		}
    		$this->_query .= " ) ";
    	}

    	$this->_query .= " GROUP BY prestaID, residenceID ";
    	$this->_query .= " ORDER BY prestaID desc ";
    	//$this->_query .= " LIMIT 0,20 ";
    	
    	return $this->doQuery();
    }

    // -------------------------------------------------------------------------------------------
    //
    // STAT 14 : CA TTC / Prestataire / Résidence (MENSUEL) 
    //
    // -------------------------------------------------------------------------------------------
    public function stat14( $args = [] )
    {    	
    	if (isset($args["year"]) && $args["year"] != "") $year = $args["year"];
    	else $year = date("Y");
    	if (isset($args["month"]) && $args["month"] != "") $month = $args["month"];
    	else $month = date("m");


    	$this->_argsQuery = [];
    	$this->_query =  " SELECT prestaID, prestaNom , residenceID , residenceNom, count(demandeTTC) as nb , sum(demandeTTC) as TotalCA, sum(demandeCommissionMontant) as TotalCommission
    				FROM ".$this->_tableStat."
    				WHERE demandeDateExecutionYear = '%s' " ;
    	$this->_argsQuery[] = $year;
		$this->_query .= " AND demandeDateExecutionMois = %d ";
		$this->_argsQuery[] = $month;

    	// -----------------------
    	// selection sur la résidence
    	// -----------------------
    	if (isset($args["residenceID"]) && $args["residenceID"]!= "")
    	{
    		$this->_query .= " AND ( ";
    		foreach ($args["residenceID"] as $key => $value) 
    		{
    			// si on a plusieurs résidence il faut un OR
    			if ($key >0) $this->_query .= " OR ";
	    		$this->_query .= "  residenceID = %d ";
	    		$this->_argsQuery[] = $value;
    		}
    		$this->_query .= " ) ";
    	}

    	$this->_query .= " GROUP BY prestaID, residenceID ";
    	$this->_query .= " ORDER BY prestaID desc ";
    	//$this->_query .= " LIMIT 0,20 ";
    	
    	return $this->doQuery();
    }

    // -------------------------------------------------------------------------------------------
    //
    // STAT 15 : CA TTC / mensuel toutes résidences (sur l'ANNUEL)
    //
    // -------------------------------------------------------------------------------------------
    public function stat15( $args = [] )
    {    	
    	if (isset($args["year"]) && $args["year"] != "") $year = $args["year"];
    	else $year = date("Y");
    	// if (isset($args["month"]) && $args["month"] != "") $month = $args["month"];
    	// else $month = date("m");


    	$this->_argsQuery = [];
    	$this->_query =  " SELECT demandeDateExecutionMois, count(demandeTTC) as nb , sum(demandeTTC) as TotalCA, sum(demandeCommissionMontant) as TotalCommission
    				FROM ".$this->_tableStat."
    				WHERE demandeDateExecutionYear = '%s' " ;
    	$this->_argsQuery[] = $year;
		// $this->_query .= " AND demandeDateExecutionMois = %d ";
		// $this->_argsQuery[] = $month;

    	// -----------------------
    	// selection sur la résidence
    	// -----------------------
    	if (isset($args["residenceID"]) && $args["residenceID"]!= "")
    	{
    		$this->_query .= " AND ( ";
    		foreach ($args["residenceID"] as $key => $value) 
    		{
    			// si on a plusieurs résidence il faut un OR
    			if ($key >0) $this->_query .= " OR ";
	    		$this->_query .= "  residenceID = %d ";
	    		$this->_argsQuery[] = $value;
    		}
    		$this->_query .= " ) ";
    	}

    	$this->_query .= " GROUP BY demandeDateExecutionMois ";
    	$this->_query .= " ORDER BY demandeDateExecutionMois asc ";
    	//$this->_query .= " LIMIT 0,20 ";
    	
    	return $this->doQuery();
    }

    // -------------------------------------------------------------------------------------------
    //
    // STAT 16 : CA TTC / Residence / mois par mois (sur l'ANNUEL)
    //
    // -------------------------------------------------------------------------------------------
    public function stat16( $args = [] )
    {    	
    	if (isset($args["year"]) && $args["year"] != "") $year = $args["year"];
    	else $year = date("Y");
    	// if (isset($args["month"]) && $args["month"] != "") $month = $args["month"];
    	// else $month = date("m");


    	$this->_argsQuery = [];
    	$this->_query =  " SELECT residenceID , residenceNom, demandeDateExecutionMois, count(demandeTTC) as nb , sum(demandeTTC) as TotalCA, sum(demandeCommissionMontant) as TotalCommission
    				FROM ".$this->_tableStat."
    				WHERE demandeDateExecutionYear = '%s' " ;
    	$this->_argsQuery[] = $year;
		// $this->_query .= " AND demandeDateExecutionMois = %d ";
		// $this->_argsQuery[] = $month;

    	// -----------------------
    	// selection sur la résidence
    	// -----------------------
    	if (isset($args["residenceID"]) && $args["residenceID"]!= "")
    	{
    		$this->_query .= " AND ( ";
    		foreach ($args["residenceID"] as $key => $value) 
    		{
    			// si on a plusieurs résidence il faut un OR
    			if ($key >0) $this->_query .= " OR ";
	    		$this->_query .= "  residenceID = %d ";
	    		$this->_argsQuery[] = $value;
    		}
    		$this->_query .= " ) ";
    	}

    	$this->_query .= " GROUP BY residenceID, demandeDateExecutionMois ";
    	$this->_query .= " ORDER BY demandeDateExecutionMois asc ";
    	//$this->_query .= " LIMIT 0,20 ";
    	
    	return $this->doQuery();
    }

	
	



// END OF CLASS@	
}