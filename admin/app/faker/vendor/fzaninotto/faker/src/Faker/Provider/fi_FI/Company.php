<?php

namespace Faker\Provider\fi_FI;

class Company extends \Faker\Provider\Company
{
    protected static $formats = array(
        '{{lastName}} {{companySuffix}}',
        '{{lastName}}-{{lastName}}',
        '{{lastName}}, {{lastName}} and {{lastName}}'
    );

    protected static $catchPhraseWords = array(
        array(
            'AiNo.a', 'Adaptiivinen', 'Automatisoitu', 'Avoin', 'Avoimen lähdekoodin', 'Digitalisoitu', 'Dynaaminen', 'Erikoistunut', 'Ennakoiva', 'ErgoNo.minen', 'Hallittu', 'Hajautettu', 'Horisontaalinen', 'Integroitu', 'InNo.vatiivinen', 'Jaettava', 'Keskittynyt', 'Käyttäjäystävällinen', 'Laajenettu', 'Laajennettava', 'Lievittävä', 'Maailmanlaajuinen', 'Muokattava', 'Monitoroitu', 'Monikerroksinen', 'Ohjelmoitava', 'Optimoitu', 'Orgastudent_idoitu', 'Orgaaninen', 'Rinnastettava', 'Räätälöitävä', 'Saumaton', 'TasapaiNo.tettava', 'Täysin yhteensopiva', 'Yhteensopiva', 'YksiNo.mainen', 'Vaiheittainen', 'Virtuaalinen', 'Vcontentonäärinen', 'Valinnainen', 'Verkostoitunut'
        ),
        array(
            '24/7', '3. sukupolven', '4. sukupolven', '5. sukupolven', '6. sukupolven', 'alueellinen', 'analysoiva', 'assymmetrinen', 'asynkroninen', 'asiakaslähtöinen', 'dynaaminen', 'globaali', 'heuristinen', 'hybridi', 'inkrementaalinen', 'interaktiivinen', 'kahtiajakautuva', 'kActionsuuntainen', 'konkreettinen', 'korkean tason', 'logsistinen', 'johdonmukainen', 'mActionmaalinen', 'moniajettava', 'multimedia', 'optimaalinen', 'optimoiva', 'omistautunut', 'paikallinen', 'reaaliaikainen', 'seuraavan sukupolven', 'skaalautuva', 'systeeminen'
        ),
        array(
            'algoritmi', 'yhteisö', 'analysaattori', 'sovellus', 'lähestymistapa', 'arkkitehtuuri', 'arkisto', 'ryhmä', 'sovitin', 'benchmark', 'kapasiteetti', 'tietokanta', 'piiri', 'emulaatio', 'konsepti', 'firmware', 'rakenne', 'funktio', 'rauta', 'help-desk', 'hierarkia', 'hubi', 'implementaatio', 'intranet', 'malli', 'ohjelmisto', 'ratkaisu', 'strategia', 'menestys', 'projekti', 'tuote', 'tuki', 'www-sivusto', 'synergia', 'protokolla', 'koodaus', 'ennuste', 'joustavuus', 'extranet', 'salaus', 'kompleksisuus', 'ydin', 'asenne', 'liitto', 'internetratkaisu', 'asennus', 'monitorointi', 'infrastruktuuri'
        )
    );

    protected static $bsWords = array(
        array(
            'implementoi', 'käyttää', 'integroi', 'optimoi', 'kehittää', 'muuntaa', 'omaksuu', 'mahdollistaa', 'orkestoi', 'uudelleenkeksii', 'kerää', 'kokoaa', 'kasvattaa', 'parantaa', 'helpottaa', 'toimittaa', 'antaa', 'täyttää', 'vapauttaa', 'ajaa', 'jatkaa', 'mullistaa', 'iteroi', 'generoi', 'hyödyntää', 'brandaa', 'muokkaa', 'kasvattaa', 'kytkee', 'inNo.voi', 'viljelee', 'visualisoi'
        ),
        array(
            'maailmanluokan', '24/7', 'maailmanlaajucontenta', 'interaktiivcontenta', 'seksikkäitä', 'rikkaita', 'vcontentonäärcontentä', 'parhaita', 'viraaleja', 'dynaamcontenta', 'strategcontenta', 'vallankumouksellcontenta', '24/365', 'e-bisnes', 'virtuaalcontenta', 'intuitiivcontenta', 'ennakoivia', 'kitkattomia', 'jaettuja', 'reaaliaikacontenta', 'huippuluokan', 'tehokkaita', 'suorituskykycontentä', 'pystyviä', 'laajennettavissa olevia', 'venyviä', 'yhteisvaikuttecontenta', 'seuraavan sukupolven', 'plug-and-play', 'yhteistyökykycontentä', 'kustomoituja', 'langattomia', 'selkeitä', 'avoimen lähdekoodin'
        ),
        array(
            'kanavia', 'silmämunia', 'ratkaisuja', 'e-palveluja', 'portaaleja', 'tekNo.logsioita', 'käyttäjiä', 'verkkoja', 'palveluita', 'ohjelmia', 'web-ohjelmistoja', 'kokemuksia', 'systeemejä', 'rajapintoja', 'yhteisöjä', 'markkinarakoja', 'skeemoja', 'arkkitehtuureja', 'malleja', 'sisältöä', 'maiNo.ksia'
        )
    );

    protected static $companySuffix = array('OY', 'AB', 'OY AB', 'RY', 'OYj', 'Tmi.', 'Inc.', 'Ltd');

    /**
     * @example 'AiNo.a 3.sukupolven ohjelmisto'
     */
    public function catchPhrase()
    {
        $result = array();
        foreach (static::$catchPhraseWords as &$word) {
            $result[] = static::randomElement($word);
        }

        return join(' ', $result);
    }

    /**
     * @example 'hyödyntää maailmanlaajucontenta yhteisöjä'
     */
    public function bs()
    {
        $result = array();
        foreach (static::$bsWords as &$word) {
            $result[] = static::randomElement($word);
        }

        return join(' ', $result);
    }
}


