<?php
/**
 * Created by PhpStorm.
 * User: PATRICK
 * Date: 4/26/2021
 * Time: 2:35 PM
 */

namespace App\Helpers;


use App\Models\User;
use GuzzleHttp\Exception\GuzzleException;
use HubSpot\Client\Crm\Contacts\Model\SimplePublicObject as ContactObject;
use HubSpot\Client\Crm\Contacts\Model\Filter as ContactFilter;
use HubSpot\Client\Crm\Contacts\Model\FilterGroup as ContactFilterGroup;
use HubSpot\Client\Crm\Contacts\Model\PublicObjectSearchRequest as ContactSearchRequest;
use HubSpot\Client\Crm\Companies\Model\SimplePublicObject as CompanyObject;
use GuzzleHttp\Client as GuzzleHttpClient;

use HubSpot\Factory;

class HubspotHelper
{
    private $hubSpot;

    public function __construct(){
        $this->hubSpot = Factory::createWithApiKey(env('HUBSPOT_API_KEY'));
    }

    public function createCompany(User $user){
        try {
            $companyProperties = array(
                "domain" => $user->website,
                "name" => $user->company_name,
                "phone" => $user->phone
            );

            $companiesInput = new CompanyObject();
            $companiesInput->setProperties($companyProperties);
            $company = $this->hubSpot->crm()->companies()->basicApi()->create($companiesInput);

            return (object)array(
                "status" => true,
                "hubSpotResult" => json_decode($company->toHeaderValue())
            );
        } catch (\Exception $e) {

            return (object)array(
                "status" => false,
                "hubSpotResult" => $e
            );
        }

    }

    public function createContact(User $user){
        try {
            $type = $user->type == 2 ? "Dealer" : "User";

            $contactProperties = array(
                "company" => $user->company_name,
                "email" => $user->email,
                "firstname" => $user->first_name,
                "lastname" => $user->last_name,
                "country" =>  $user->country()->first()->name,
                "phone" => $user->phone,
                "website" => $user->website,
                "contact_type" => $type,
                "hs_content_membership_status"=> "active",
                "deals" => $user->advertisements()->where('auto', false)->count(),
                "deals_xml_" => $user->advertisements()->where('auto', true)->count()
            );

            $contactInput = new ContactObject();
            $contactInput->setProperties($contactProperties);
            $contact = $this->hubSpot->crm()->contacts()->basicApi()->create($contactInput);

            return (object)array(
                "status" => true,
                "hubSpotResult" => json_decode($contact->toHeaderValue())
            );

        } catch (\Exception $e) {

            return (object)array(
                "status" => false,
                "hubSpotResult" => $e
            );
        }
    }

    public function updateContact(User $user){
        try {

            $type = $user->type == 2 ? "Dealer" : "User";

            $contactProperties = array(
                "company" => $user->company_name,
                "email" => $user->email,
                "firstname" => $user->first_name,
                "lastname" => $user->last_name,
                "phone" => $user->phone,
                "country" => $user->country()->first()->name,
                "website" => $user->website,
                "contact_type" => $type,
                "hs_content_membership_status"=> "active",
                "deals" => $user->advertisements()->where('auto', false)->count(),
                "deals_xml_" => $user->advertisements()->where('auto', true)->count()
            );
            if(count($this->searchContact($user)->hubSpotResult) > 0){
                $contactId = $this->searchContact($user)->hubSpotResult[0]->id;

                $contactInput = new ContactObject();
                $contactInput->setProperties($contactProperties);
                $contact = $this->hubSpot->crm()->contacts()->basicApi()->update($contactId,$contactInput);

                return (object)array(
                    "status" => true,
                    "hubSpotResult" => json_decode($contact->toHeaderValue())
                );
            }else{
                return (object)array(
                    "status" => true,
                    "hubSpotResult" => "Contact not found"
                );
            }

        } catch (\Exception $e) {

            return (object)array(
                "status" => false,
                "hubSpotResult" => $e
            );
        }
    }

    public function searchContact(User $user){
        try {

            $filter = new ContactFilter();
            $filter
                ->setOperator('EQ')
                ->setPropertyName('email')
                ->setValue($user->email);

            $filterGroup = new ContactFilterGroup();
            $filterGroup->setFilters([$filter]);

            $searchRequest = new ContactSearchRequest();
            $searchRequest->setFilterGroups([$filterGroup]);

            $contactsPage = $this->hubSpot->crm()->contacts()->searchApi()->doSearch($searchRequest);


            return (object)array(
                "status" => true,
                "hubSpotResult" => json_decode($contactsPage->toHeaderValue())->results
            );


        } catch (\Exception $e) {

            return (object)array(
                "status" => false,
                "hubSpotResult" => $e
            );
        }

    }

    public function createNote(User $user, $message){
        try {
            $client = new GuzzleHttpClient([
                'headers' => [
                    'Content-Type' => 'application/json',
                ]
            ]);

            if(count($this->searchContact($user)->hubSpotResult) > 0){
                $contactId = $this->searchContact($user)->hubSpotResult[0]->id;
                $response = $client->request('POST', 'https://api.hubapi.com/engagements/v1/engagements?hapikey=' . env('HUBSPOT_API_KEY'), [
                    'body' => json_encode([
                        'engagement' => [
                            'active' => true,
                            'ownerId' => 1,
                            'type' => 'NOTE',
                        ],
                        'associations' => [
                            'contactIds' => [$contactId],
                            'companyIds' => [],
                            'dealIds' => [],
                            'ownerIds' => [],
                            'ticketIds' => []
                        ],
                        'attachments' => [],
                        'metadata' => [
                            'body' => $message
                        ]
                    ]),

                ]);
                return (object)array(
                    "status" => true,
                    "hubSpotResult" => $response->getReasonPhrase()
                );
            }else{
                return (object)array(
                    "status" => true,
                    "hubSpotResult" => "Contact not found"
                );
            }

        } catch (GuzzleException $exception) {

            return (object)array(
                "status" => false,
                "result" => $exception
            );
        }
    }
}