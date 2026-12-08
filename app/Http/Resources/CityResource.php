public function toArray($request): array
{
    return [
        'id' => $this->id,
        'province_id' => $this->province_id,
        'code' => $this->code,
        'name' => $this->name,
        'province' => new ProvinceResource($this->whenLoaded('province')),
        'created_at' => $this->created_at,
        'updated_at' => $this->updated_at,
    ];
}