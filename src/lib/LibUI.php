<?php

/** 
 * LibUI.php
 *
 * Llibreria d'interfície d'usuari.
 *
 * @author Josep Ciberta
 * @license https://opensource.org/licenses/GPL-3.0 GNU General Public License version 3
 */

/**
 * Classe UI.
 * Classe per a la interfície d'usuari.
 */
class UI
{
    // Opcions d'interfície d'usuari.
    const ouiNOMES_LECTURA = 1; // Indica si el camp és pot escriure o no.
    const ouiREQUERIT = 2;         // Indica si el camp és obligatori.

    private static function clean(mixed $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Crea un camp de tipus text.
     * @param string $Nom Nom del element.
     * @param integer $Longitud Longitud màxima.
     * @param array $off Opcions del formulari.
     * @param mixed $Valor Valor per defecte de l'element.
     * @param integer $MaximCaracters Màxim de caràcters.
     * @return string Codi HTML.
     */
    public static function Text(string $Nom, int $Longitud, array $off = [], $Valor = null, int $MaximCaracters = 0)
    {
        $Nom = self::clean($Nom);
        $Valor = self::clean($Valor);
        $Requerit = (in_array(self::ouiREQUERIT, $off) ? ' required' : '');
        $NomesLectura = (in_array(self::ouiNOMES_LECTURA, $off) ? ' readonly' : '');
        $MaximCaracters = ($MaximCaracters != 0) ? ' maxlength=' . $MaximCaracters : '';
        $sRetorn = "<input class='form-control' type='text' style='width:$Longitud" . "px' id='edt_$Nom' name='edt_$Nom' value='$Valor' $Requerit $NomesLectura $MaximCaracters>";
        return $sRetorn;
    }

    public static function TextPassword(string $Nom, int $Longitud, array $off = [], $Valor = null, int $MaximCaracters = 0)
    {
        $Nom = self::clean($Nom);
        $Valor = self::clean($Valor);
        $Requerit = (in_array(self::ouiREQUERIT, $off) ? ' required' : '');
        $NomesLectura = (in_array(self::ouiNOMES_LECTURA, $off) ? ' readonly' : '');
        $MaximCaracters = ($MaximCaracters != 0) ? ' maxlength=' . $MaximCaracters : '';
        $sRetorn = "<input class='form-control' type='password' style='width:$Longitud" . "px' id='edt_$Nom' name='edt_$Nom' value='$Valor' $Requerit $NomesLectura $MaximCaracters>";
        return $sRetorn;
    }

    /**
     * Crea un camp de tipus enter.
     * @param string $Nom Nom del element.
     * @param integer $Longitud Longitud màxima.
     * @param array $off Opcions del formulari.
     * @param mixed $Valor Valor per defecte de l'element.
     * @return string Codi HTML.
     */
    public static function TextInteger(string $Nom, int $Longitud, array $off = [], $Valor = null)
    {
        $Nom = self::clean($Nom);
        $Valor = self::clean($Valor);
        $Requerit = (in_array(self::ouiREQUERIT, $off) ? ' required' : '');
        $NomesLectura = (in_array(self::ouiNOMES_LECTURA, $off) ? ' readonly' : '');
        $onkeydown = 'if (!["Backspace", "Delete", "ArrowLeft", "ArrowRight", "Enter", "Tab"].includes(event.key) && !/^[0-9]$/.test(event.key)) { event.preventDefault(); }';
        $sRetorn = "
            <input class='form-control' type='text' style='width:$Longitud" . "px' id='edt_$Nom' name='edt_$Nom' value='$Valor' $Requerit $NomesLectura 
            onkeydown='$onkeydown'
            >";
        return $sRetorn;
    }

    /**
     * Crea un camp de tipus real.
     * @param string $Nom Nom del element.
     * @param integer $Longitud Longitud màxima.
     * @param array $off Opcions del formulari.
     * @param mixed $Valor Valor per defecte de l'element.
     * @return string Codi HTML.
     */
    public static function TextReal(string $Nom, int $Longitud, array $off = [], $Valor = null)
    {
        $Nom = self::clean($Nom);
        $Valor = self::clean($Valor);
        $Requerit = (in_array(self::ouiREQUERIT, $off) ? ' required' : '');
        $NomesLectura = (in_array(self::ouiNOMES_LECTURA, $off) ? ' readonly' : '');
        $onkeydown = 'if (!["Backspace", "Delete", "ArrowLeft", "ArrowRight", "Enter", "Tab", "."].includes(event.key) && !/^[0-9]$/.test(event.key)) { event.preventDefault(); }';
        $sRetorn = "
            <input class='form-control' type='text' style='width:$Longitud" . "px' id='edt_$Nom' name='edt_$Nom' value='$Valor' $Requerit $NomesLectura 
            onkeydown='$onkeydown'
            >";
        return $sRetorn;
    }

    /**
     * Crea una àrea de text.
     * @param string $Nom Nom del element.
     * @param integer $Longitud Longitud màxima.
     * @param integer $Files Files de l'àrea (determina l'altura).
     * @param array $off Opcions del formulari.
     * @param mixed $Valor Valor (contingut) per defecte de l'element.
     * @return string Codi HTML.
     */
    public static function TextArea(string $Nom, int $Longitud, int $Files, array $off = [], $Valor = null): string
    {
        $Nom = self::clean($Nom);
        $Valor = self::clean($Valor);
        $Requerit = (in_array(self::ouiREQUERIT, $off) ? ' required' : '');
        $NomesLectura = (in_array(self::ouiNOMES_LECTURA, $off) ? ' readonly' : '');
        $html = "<textarea class='form-control' id='$Nom' name='$Nom' rows='$Files' style='width:$Longitud" . "px' $Requerit $NomesLectura>$Valor</textarea>";
        return $html;
    }

    /**
     * Crea un camp de tipus data.
     * @param string $Nom Nom del element.
     * @param array $off Opcions del formulari.
     * @param mixed $Valor Valor per defecte de l'element.
     * @return string Codi HTML.
     */
    public static function TextDate(string $Nom, array $off = [], $Valor = null)
    {
        $Nom = self::clean($Nom);
        $Valor = self::clean($Valor);
        $Requerit = (in_array(self::ouiREQUERIT, $off) ? ' required' : '');
        $NomesLectura = (in_array(self::ouiNOMES_LECTURA, $off) ? ' readonly' : '');
        $sRetorn = "<input class='form-control' type='date' style='width:175px' id='edt_$Nom' name='edt_$Nom' value='$Valor' $Requerit $NomesLectura>";
        return $sRetorn;
    }

    /**
     * Crea un camp de tipus hora.
     * @param string $Nom Nom del element.
     * @param array $off Opcions del formulari.
     * @param mixed $Valor Valor per defecte de l'element.
     * @return string Codi HTML.
     */
    public static function TextTime(string $Nom, array $off = [], $Valor = null)
    {
        $Nom = self::clean($Nom);
        $Valor = self::clean($Valor);
        $Requerit = (in_array(self::ouiREQUERIT, $off) ? ' required' : '');
        $NomesLectura = (in_array(self::ouiNOMES_LECTURA, $off) ? ' readonly' : '');
        $sRetorn = "<input class='form-control' type='time' style='width:100px' id='edt_$Nom' name='edt_$Nom' value='$Valor' $Requerit $NomesLectura>";
        return $sRetorn;
    }

    /**
     * Crea un camp de tipus data i hora.
     * @param string $Nom Nom del element.
     * @param array $off Opcions del formulari.
     * @param mixed $Valor Valor per defecte de l'element.
     * @return string Codi HTML.
     */
    public static function TextDateTime(string $Nom, array $off = [], $Valor = null)
    {
        $Nom = self::clean($Nom);
        $Valor = self::clean($Valor);
        $Requerit = (in_array(self::ouiREQUERIT, $off) ? ' required' : '');
        $NomesLectura = (in_array(self::ouiNOMES_LECTURA, $off) ? ' readonly' : '');
        $sRetorn = "<input class='form-control' type='datetime-local' style='width:225px' id='edt_$Nom' name='edt_$Nom' value='$Valor' $Requerit $NomesLectura>";
        return $sRetorn;
    }

    /**
     * Crea un camp de tipus checkbox.
     * @param string $Nom Nom del element.
     * @param bool $Valor Valor per defecte de l'element.
     * @param array $off Opcions del formulari.
     * @param string $onChange Funció que crida l'event onChange (opcional).
     * @return string Codi HTML del checkbox.
     */
    public static function CheckBox(string $Nom, bool $Valor, array $off = [], $onChange = '')
    {
        $Nom = 'chb_' . self::clean($Nom);
        $Requerit = (in_array(self::ouiREQUERIT, $off) ? ' required' : '');
        $NomesLectura = (in_array(self::ouiNOMES_LECTURA, $off) ? ' disabled' : '');
        $TextValor = $Valor ? ' value=1 checked ' : ' value=0 ';
        $onChange = ($onChange = '') ? '' : 'onchange="ActualitzaTaula(this);"';
        $sRetorn = '<input type="checkbox" id="' . $Nom . '" name="' . $Nom . '" ' . $TextValor . $Requerit . $NomesLectura . $onChange . '>';
        return $sRetorn;
    }

    /**
     * Crea una llista desplegable (combobox) HTML com a 2 cel·les d'una taula.
     * @param string $Nom Nom del desplegable.
     * @param integer $Longitud Longitud del desplegable.
     * @param array $Valors Array associatiu amb les parelles de clau-valor.
     * @param array $off Opcions del formulari.
     * @param mixed $CodiSeleccionat Codi de la llista seleccionat per defecte.
     * @param string $onChange Funció que crida l'event onChange (opcional).
     * @return string
     */
    public static function DropDown(string $Nom, int $Longitud, array $Valors, array $off = [], $CodiSeleccionat = null, $onChange = ''): string
    {
        $Nom = self::clean($Nom);
        $NomesLectura = (in_array(self::ouiNOMES_LECTURA, $off) ? ' disabled' : '');
        $CodiSeleccionat = strtoupper($CodiSeleccionat);
        $sRetorn = '';
        $onChange = ($onChange = '') ? '' : 'onchange="ActualitzaTaula(this);"';
        $sRetorn .= "  <select class='form-select' $NomesLectura style='width:" . $Longitud . "px' id='cmb_$Nom' name='cmb_$Nom' $onChange>";
        foreach ($Valors as $Clau => $Valor) {
            $Selected = (($CodiSeleccionat != '') && ($Clau == $CodiSeleccionat)) ? ' selected ' : '';
            $sRetorn .= '<option value="' . self::clean($Clau) . '"' . $Selected . '>' . $Valor . '</option>';
        }
        $sRetorn .= '  </select>';
        return $sRetorn;
    }

    public static function DataList(string $Nom, int $Longitud, array $Valors, array $off = []): string
    {
        $Nom = self::clean($Nom);
        $html = "<input class='form-control' style='width:" . $Longitud . "px' list='dl_$Nom' id='dl_$Nom' name='$Nom'>";
        $html .= "<datalist id='list-$Nom'>";
        foreach ($Valors as $opt) {
            $html .= "<option value='" . self::clean($opt) . "'>";
        }
        $html .= "</datalist>";
        return $html;
    }

	/**
	 * Crea un element amagat per posar una variable.
	 * @param string $Nom Nom de l'element.
	 * @param string $Valor Valor l'element.
	 * @return string Codi HTML de l'element.
	 */
	public static function Hidden(string $Nom, string $Valor = '') {
		return "<input type=hidden id='$Nom' name='$Nom' value='$Valor'>";
	}

	/**
	 * Crea un enllaç a una altra pàgina.
	 * @param string $Nom Nom del element.
	 * @param string $Titol Títol del control.
	 * @param string $URL Enllaç.
     * @param bool $Nou Pàgina nove.
	 * @return string Codi HTML per a l'enllaç.
	 */
	public static function Link(string $Nom, string $Titol, string $URL, bool $Nou = true) {
        $Nom = self::clean($Nom);
		$Nom = 'lnk__' . $Nom;
        $Target = $Nou ? 'target=_blank' : '';
		$sRetorn = "<a $Target href='$URL'>$Titol</a>";
//		$sRetorn = '<a target=_blank href="'.$URL.'">'.$Titol.'</a>';
		return $sRetorn;
	}

	/**
	 * Crea un botó.
	 * @param string $Nom Nom del botó.
	 * @param string $Titol Títol del botó.
	 * @param string $URL URL de l'opció.
	 * @return string Codi HTML del botó.
	 */
	public static function Button(string $Nom, string $Titol, string $URL): string {
        $Nom = self::clean($Nom);
        $Titol = self::clean($Titol);
		$sRetorn = "<a href='$URL' class='btn btn-primary active' role='button' aria-pressed='true' ".
			" name='$Nom'>$Titol</a>&nbsp;";
		return $sRetorn;
	}	
	
	/**
	 * Crea un botó que executa una funció JavaScript.
	 * @param string $Nom Nom del botó.
	 * @param string $Titol Títol del botó.
	 * @param string $Funcio Funció JavaScript.
	 * @param bool $Deshabilitat Botó deshabilitat.
	 * @return string Codi HTML del botó.
	 */
	public static function ButtonJS(string $Nom, string $Titol, string $Funcio, $Deshabilitat = False): string {
        $Nom = self::clean($Nom);
        $Titol = self::clean($Titol);
		$Deshabilitat = $Deshabilitat ? ' disabled ' : '';
		$sRetorn = "<a href=# class='btn btn-primary active $Deshabilitat' role='button' aria-pressed='true' ".
			" name='$Nom'".
			" onClick='$Funcio'>$Titol</a>&nbsp;";
		return $sRetorn;
	}

    /**
	 * Crea un text amb format ric (tipus RichEdit o RichMemo).
	 * @param string $Nom Nom del element.
	 * @param integer $Longitud Longitud del text.
	 * @param integer $Altura Altura del text.
	 * @param array $off Opcions del formulari.
	 * @param mixed $Valor Valor del text per defecte.
	 * @return string Codi HTML del text enriquit.
	 */
    public static function RichText(string $Nom, int $Longitud, int $Altura, array $off = [], $Valor = ''): string {
        $NomesLectura = (in_array(self::ouiNOMES_LECTURA, $off) ? ' disabled' : '');
        $Nom = self::clean($Nom);
        $Valor = self::clean($Valor);
		$Nom = 'red_' . $Nom;
		$sRetorn = "<textarea class='summernote' name='$Nom'>$Valor</textarea>";

		$JS = "<script>$(document).ready(function() {";
		if ($NomesLectura)
			$JS .= "$('textarea[name=".'"'.$Nom.'"'."]').summernote('disable');";
        else 
            $JS .= "$('textarea[name=".'"'.$Nom.'"'."]').summernote({lang:'ca-ES',height:$Altura,width:$Longitud});";
		$JS .= "});</script>";

		return $sRetorn.$JS;
	}

}
