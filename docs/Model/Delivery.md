# # Delivery

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**delivery_location** | [**\RossAddison\StorecoveClient\Model\DeliveryDeliveryLocation**](DeliveryDeliveryLocation.md) |  | [optional]
**requested_delivery_period** | **string** | The requested delivery period. Used only for DocumentOrder. Will also be used for DocumentOrder order lines, if that order line does not specify its own delivery period. | [optional]
**actual_delivery_date** | **string** | The actual date of the delivery. Used only for Invoice | [optional]
**quantity** | **float** | The quantity of the delivery. Used only for Invoice | [optional]
**delivery_party_name** | **string** | DEPRECATED. Use deliveryParty. The name of the party that took delivery. Used only for Invoice | [optional]
**delivery_party** | [**\RossAddison\StorecoveClient\Model\DeliveryParty**](DeliveryParty.md) |  | [optional]
**shipment** | [**\RossAddison\StorecoveClient\Model\Shipment**](Shipment.md) |  | [optional]
**shipping_marks** | **string** | DEPRECATED. Use the shipment object. A text that the buyer requests to be printed on the packing labels. Used only for DocumentOrder. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
