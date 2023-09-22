<?php

namespace App\Kafka\Avro;

class AvroMessage
{
    public static function encode($data, $schema, $id): string
    {
        try {
            $io = new \AvroStringIO();
            $io->write(pack('C', 0)); // magic byte - subject version
            $encoder = new \AvroIOBinaryEncoder($io);
            $writer  = new \AvroIODatumWriter($schema);
            $writer->write($data, $encoder);

            return $io->string();
        } catch (\Throwable $e) {
            report($e);

            return '';
        }
    }

    public static function decode($data, $schema, $id): array|string|null
    {
        try {
            $schema = \AvroSchema::parse($schema);
            $datumReader  = new \AvroIODatumReader($schema);
            $io           = new \AvroStringIO($data);
            $io->write(pack('C', 0)); // magic byte - subject version
            $io->write(pack('N', $id));
            $decoder      = new \AvroIOBinaryDecoder($io);

            return $datumReader->read($decoder);
        } catch (\Throwable $e) {
            report($e);

            return null;
        }
    }
}
