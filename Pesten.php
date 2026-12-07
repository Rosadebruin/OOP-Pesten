<?php

Class Kaart {
  private $waarde;
  private $teken;
  function __construc($waarde,$teken){
    $this->waarde = $waarde;
    $this->teken = $teken;
  }
}

public function GetWaarde(){return $this->waarde;}
public function GetTeken(){return $this->teken;}

public function ShowKaart(){
// echo hier de waarde van kaart, maar ook het teken.
  echo("de waarde:" + $waarde);
  echo("het teken:" + $teken);

}

Class Deck{
  public $Kaarten;
  private $waardes; //(‘2’ t/m ‘10’ , ‘ J’ , ‘Q’ , ‘K’ , ‘A’)
  private $tekens; 
  function __construct(){
    //deze code word uitgevoerd wanneer het object word aangemaakt. 
    } 
}


?>