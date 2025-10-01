<?php


use App\Models\Employer;
use App\Models\Job;

// it or test
it('belongs to an employer', function () {
    // AAA

    // Arrange arrange your world create your world to run the test.
    $employer = Employer::factory()->create();
    $job = Job::factory()->create([
        'employer_id' => $employer->id
    ]);

    // Act perform some kind of action & in this case we will do both act and assert but often they're separated.
    expect($job->employer()->is($employer))->toBeTrue();

    // Assert what did you expect to happen as a result of this assert
});

it('can have tags', function () {

    $job = Job::factory()->create();

    $job->tag('Frontend');

    expect($job->tags)->toHaveCount(1);
});
