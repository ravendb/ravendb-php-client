<?php

namespace RavenDB\Documents\Changes;

interface DocumentChangesInterface
{
    public function forDocument(string $docId): ChangesObservableInterface;

    public function forAllDocuments(): ChangesObservableInterface;

    public function forDocumentsStartingWith(string $docIdPrefix): ChangesObservableInterface;

    /**
     * @param string $collectionNameOrClass collection name, or an entity class name resolved through the conventions
     */
    public function forDocumentsInCollection(string $collectionNameOrClass): ChangesObservableInterface;
}
