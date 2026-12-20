<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $value = "", $required = false)
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label, "type" => $type,
            "options" => $options, "value" => $value, "required" => $required
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table>';
        foreach ($this->fields as $f) {
            $name = $this->e($f["name"]);
            $val  = $f["value"];
            $req  = $f["required"] ? " required" : "";

            echo '<tr><td><label>' . $this->e($f["label"]) . '</label></td><td>';

            switch ($f["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . '>'
                        . $this->e($val) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($f["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$val) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($f["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$val) ? " checked" : "";
                        echo '<label><input type="radio" name="' . $name . '" value="'
                            . $this->e($v) . '"' . $chk . $req . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $dipilih = is_array($val) ? array_map('strval', $val) : [];
                    foreach ($f["options"] as $v => $label) {
                        $chk = in_array((string)$v, $dipilih, true) ? " checked" : "";
                        echo '<label><input type="checkbox" name="' . $name . '[]" value="'
                            . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;

                case "date":
                    echo '<input type="date" name="' . $name . '" value="'
                        . $this->e($val) . '"' . $req . '>';
                    break;

                default:
                    echo '<input type="text" name="' . $name . '" value="'
                        . $this->e($val) . '"' . $req . '>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}