<?php

namespace RavenDB\Documents\Changes;

interface TimeSeriesChangesInterface
{
    public function forAllTimeSeries(): ChangesObservableInterface;

    public function forTimeSeries(string $timeSeriesName): ChangesObservableInterface;

    public function forTimeSeriesOfDocument(string $documentId, ?string $timeSeriesName = null): ChangesObservableInterface;
}
