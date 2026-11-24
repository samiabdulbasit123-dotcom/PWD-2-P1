<?php


class Mamalia
{
    private $namaMamalia, $umurMamalia;


    function setNama($nama)
    {
        $this->namaMamalia = $nama;
    }
    function setUmur($umur)
    {
        $this->umurMamalia = $umur;
    }


    function getNama()
    {
        return $this->namaMamalia;
    }
    function getUmur()
    {
        return $this->umurMamalia;
    }
}

class Anjing extends Mamalia
{
    function suara()
    {
        return "guk guk guk";
    }
}

class Kucing extends Mamalia
{
    function suara()
    {
        return "meong meong";
    }
}

$anjing = new Anjing();

$anjing->setNama("jhon");
$anjing->setUmur(12);

echo "nama mamalia : " . $anjing->getNama();
echo ",    umur : " . $anjing->getUmur();
echo ",    suara        : " . $anjing->suara();
echo ",    tipe      : " . get_class($anjing);


$kucing = new Kucing();

$kucing->setNama("thomas");
$kucing->setUmur(5);

echo "nama mamalia : " . $kucing->getNama();
echo ",    umur : " . $kucing->getUmur();
echo ",    suara        : " . $kucing->suara();
echo ",    tipe      : " . get_class($kucing);

