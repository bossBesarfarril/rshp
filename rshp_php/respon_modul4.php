<?php
// classes/Respon.php

class Respon {
    public bool $status;
    public string $message;
    public $data; 

    public function __construct(bool $status, string $message, $data = null) {
        $this->status = $status;
        $this->message = $message;
        $this->data = $data;
    }
}
?>