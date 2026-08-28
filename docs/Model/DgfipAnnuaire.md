# # DgfipAnnuaire

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**routing_code_label** | **string** | Human-readable label for the routing code (annuaire central libelleCodeRoutage). Mandatory when the identifier carries a routing code. | [optional]
**address** | [**\RossAddison\StorecoveClient\Model\DgfipAnnuaireAddress**](DgfipAnnuaireAddress.md) |  | [optional]
**start_date** | **\DateTime** | Planned start date (dateDebutEffet) for the annuaire line. Defaults to today + 2 days (annuaire central rule G1.87 buffer). | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
