<?php
//prüfung auf verbotene Begriffe
function enthaeltVerboteneWoerter($text){
    //1. Liste an verbotenen Wörtern
    $blacklist = ['waffe', 'droge', 'porno', 'hausaufgabe'];

    //2. Den regEX dynamisch aufbauen
    //(waffe|droge|porno|hausaufgabe) /iu
    //i steht für "case-insensitive"
    //u steht für Umlaute und SOnderzeichen (utf-8)
    $pattern = '/(' . implode('|', $blacklist) . ')/iu';

    //3. Prüfung: Gibt es einen Treffer?
    if(preg_match($pattern,$text)){
        //Treffer - Text enthält ein verbotenes Wort
        return true;
    }
    return false;
}

//FUnktion für ein sicheres Passwort
//1 Groß- und kleinbuchstabe, 1 Ziffer, 1 SOnderzeichen, mind 8. zeichen
function istPasswortSicher($passwort){
    //regEX
    $regEX = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/';

    return preg_match($regEX, $passwort);

}


?>