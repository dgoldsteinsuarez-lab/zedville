<?php

namespace App\Support;

/**
 * French writes a space before ? ! : ; and inside « », and between the thousands of a number. In the files it is an
 * ordinary one, which let the line break there: a line could begin with a lonely "!" or a number be cut in two. As the
 * texts are read (App\Support\BeginnerTranslationLoader, App\Support\ContentTranslations) it becomes one that doesn't break.
 */
class FrenchSpaces
{
    /** A colon followed by a letter is a value of the text (":name"), not punctuation. */
    private const WHERE = '/ (?=[?!»]|[:;](?!\w))|(?<=«) |(?<=\d) (?=\d{3}(?!\d))/u';

    /** Every text of a list, however deep. */
    public static function in(array $texts): array
    {
        array_walk_recursive($texts, function (&$text) {
            if (is_string($text)) {
                $text = preg_replace(self::WHERE, "\u{00A0}", $text) ?? $text;
            }
        });

        return $texts;
    }
}
