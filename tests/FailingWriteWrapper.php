<?php

namespace React\Tests\Stream;

class FailingWriteWrapper
{
    public $context;
    private $attempts = 0;

    public function stream_open($path, $mode, $options, &$opened_path)
    {
        return true;
    }

    public function stream_eof()
    {
        return false;
    }

    public function stream_set_option($option, $arg1, $arg2)
    {
        return true;
    }

    public function stream_write($data)
    {
        return $this->attempts++ === 0 ? 0 : false;
    }
}
